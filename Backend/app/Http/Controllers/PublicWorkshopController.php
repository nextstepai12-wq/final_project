<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Services\WorkshopPhase;
class PublicWorkshopController extends Controller
{
    /** الورشات القادمة/الجارية + الورشات المسجلة (اللي إلها فيديو) */
    public function index(Request $request)
    {
        $rows = DB::table('workshops as w')
            ->join('centers as c', 'c.id', '=', 'w.center_id')
            ->leftJoin('workshop_registrations as r', function ($j) {
                $j->on('r.workshop_id', '=', 'w.id')->where('r.status', 'registered');
            })
            ->where('c.status', 'active')            // مركز موقوف = ورشاته تختفي
            ->where('w.status', 'published')
            ->where(function ($q) {
                // ما انتهت (بما فيها الجارية الآن) أو إلها تسجيل فيديو
                $q->whereRaw(
                    "coalesce(w.ends_at, date_trunc('day', w.starts_at) + interval '1 day') >= ?",
                    [now()]
                )->orWhereRaw("coalesce(w.youtube_id, '') <> ''");
            })
            ->groupBy('w.id', 'c.name')
            ->select('w.*', 'c.name as organizer_name', DB::raw('count(r.id) as registered_count'))
            ->get();

        $registeredIds = auth()->check()
            ? DB::table('workshop_registrations')
                ->where('user_id', auth()->id())->where('status', 'registered')
                ->pluck('workshop_id')->all()
            : [];

        $rows->transform(function ($w) use ($registeredIds) {
            $start = Carbon::parse($w->starts_at);
          $phase = WorkshopPhase::of($w);
            $isReg = in_array($w->id, $registeredIds);
            $full  = $w->capacity && $w->registered_count >= $w->capacity;

            $w->phase         = $phase;
            $w->is_upcoming   = $phase !== 'ended';          // قادمة أو جارية
            $w->is_registered = $isReg;
            $w->is_full       = (bool) $full;
            $w->can_register  = $phase === 'upcoming' && ! $full && ! $isReg;

            // رابط البث: للمسجل فقط، وطول ما الورشة ما انتهت. وما بنمرره لغيره أبداً
            $w->join_url = ($isReg && $phase !== 'ended') ? $w->meeting_url : null;
            unset($w->meeting_url);

            $w->topics_list = $w->topics ? (json_decode($w->topics, true) ?: []) : [];

            // التسجيل بيظهر فقط بعد انتهاء الورشة
            $w->video_id = $phase === 'ended' ? $this->extractYoutubeId($w->youtube_id) : null;

            $w->thumb_url = $w->thumbnail
                ? (Str::startsWith($w->thumbnail, ['http://', 'https://'])
                    ? $w->thumbnail
                    : asset('storage/' . ltrim($w->thumbnail, '/')))
                : ($w->video_id ? "https://img.youtube.com/vi/{$w->video_id}/maxresdefault.jpg" : null);

            $w->date_label = $start->translatedFormat('l j F Y • h:i A');
            return $w;
        });

        // القادمة/الجارية أولاً (الأقرب فالأبعد) ثم المسجلة (الأحدث فالأقدم)
        [$upcoming, $past] = $rows->partition(fn ($w) => $w->is_upcoming);
        $workshops = $upcoming->sortBy('starts_at')->merge($past->sortByDesc('starts_at'))->values();

        $wsData = $workshops->mapWithKeys(fn ($w) => [$w->id => [
            'id'            => $w->id,
            'title'         => $w->title,
            'desc'          => $w->description,
            'category'      => $w->category,
            'level'         => $w->level,
            'instructor'    => $w->instructor_name,
            'role'          => $w->instructor_role,
            'organizer'     => $w->organizer_name,
            'location'      => $w->location,
            'mode'          => $w->delivery_mode,
            'date'          => $w->date_label,
            'duration'      => $w->duration,
            'topics'        => $w->topics_list,
            'upcoming'      => $w->is_upcoming,
            'phase'         => $w->phase,
            'phase_label'   => WorkshopPhase::label($w->phase),
            'video_id'      => $w->video_id,
            'join_url'      => $w->join_url,
            'capacity'      => $w->capacity,
            'registered'    => (int) $w->registered_count,
            'is_registered' => $w->is_registered,
            'full'          => $w->is_full,
            'can_register'  => $w->can_register,
            'register_url'  => route('workshops.register', $w->id),
            'cancel_url'    => route('workshops.cancel', $w->id),
        ]]);

        $categories = $workshops->pluck('category')->filter()->unique()->values();

        return view('workshops', compact('workshops', 'registeredIds', 'wsData', 'categories'));
    }

    public function show(string $slug)
    {
        $workshop = DB::table('workshops as w')
            ->join('centers as c', 'c.id', '=', 'w.center_id')
            ->where('c.status', 'active')
            ->where('w.slug', $slug)
            ->where('w.status', 'published')
            ->select('w.*', 'c.name as organizer_name')
            ->first();

        abort_if(! $workshop, 404);

        $registeredCount = DB::table('workshop_registrations')
            ->where('workshop_id', $workshop->id)->where('status', 'registered')->count();

        $isRegistered = auth()->check() && DB::table('workshop_registrations')
            ->where('workshop_id', $workshop->id)->where('user_id', auth()->id())
            ->where('status', 'registered')->exists();

        $phase = WorkshopPhase::of($workshop);

        // رابط البث للمسجل فقط وقبل الانتهاء
        if (! ($isRegistered && $phase !== 'ended')) {
            $workshop->meeting_url = null;
        }
        // الفيديو بعد الانتهاء فقط
        if ($phase !== 'ended') {
            $workshop->youtube_id = null;
        }

        return view('workshops.show', compact('workshop', 'registeredCount', 'isRegistered', 'phase'));
    }

    public function register(int $workshop): RedirectResponse
    {
        $user = auth()->user();   // الـ route لازم يكون خلف middleware('auth')

        $result = DB::transaction(function () use ($workshop, $user) {
            // قفل الصف: لو اثنين سجلوا آخر مقعد بنفس اللحظة ما يتجاوز العدد
            $w = DB::table('workshops')->where('id', $workshop)->lockForUpdate()->first();

            if (! $w || $w->status !== 'published') return 'unavailable';

            $centerActive = DB::table('centers')
                ->where('id', $w->center_id)->where('status', 'active')->exists();
            if (! $centerActive) return 'unavailable';

            // التسجيل بيتقفل عند البداية
            if (WorkshopPhase::of($w) !== 'upcoming') return 'closed';

            $mine = DB::table('workshop_registrations')
                ->where('workshop_id', $w->id)->where('user_id', $user->id)->first();

            if ($mine && $mine->status === 'registered') return 'already';

            if ($w->capacity) {
                $count = DB::table('workshop_registrations')
                    ->where('workshop_id', $w->id)->where('status', 'registered')->count();
                if ($count >= $w->capacity) return 'full';
            }

            $fields = [
                'status'        => 'registered',
                'student_name'  => $user->name,
                'student_email' => $user->email,
                'student_major' => $user->profile?->currentMajor?->title,
                'updated_at'    => now(),
            ];

            if ($mine) {
                // إعادة تسجيل: نحدّث نفس الصف وما نلمس created_at
                DB::table('workshop_registrations')->where('id', $mine->id)->update($fields);
            } else {
                DB::table('workshop_registrations')->insert($fields + [
                    'workshop_id' => $w->id,
                    'user_id'     => $user->id,
                    'created_at'  => now(),
                ]);
            }

            return 'ok';
        });


        // إشعار الطالب
\App\Models\UserNotification::notify(
    $user->id,
    'workshop',
    'تم تأكيد حجز مقعدك في ورشة: ' . $w->title,
    'تم تسجيلك بنجاح وسيتواصل معك المركز قبل موعد الانعقاد.',
    url('/student/training')
);

// إشعار صاحب المركز إذا كانت الورشة تابعة لمركز
if ($w->center_id) {
    $centerOwner = DB::table('centers')->where('id', $w->center_id)->value('created_by'); // أو user_id
    if ($centerOwner) {
        \App\Models\UserNotification::notify(
            $centerOwner,
            'workshop',
            'تسجيل جديد في ورشة: ' . $w->title,
            'قام الطالب ' . $user->name . ' بحجز مقعد في الورشة.',
            url('/center/workshops')
        );
    }
}
        return match ($result) {
            'ok'      => back()->with('status', 'تم تسجيلك في الورشة.'),
            'already' => back()->with('status', 'أنتِ مسجلة مسبقاً.'),
            'full'    => back()->with('error', 'اكتمل عدد المقاعد.'),
            'closed'  => back()->with('error', 'انتهى التسجيل في هذه الورشة.'),
            default   => back()->with('error', 'هذه الورشة غير متاحة للتسجيل.'),
        };
    }

    public function cancel(int $workshop): RedirectResponse
    {
        $w = DB::table('workshops')->where('id', $workshop)->first();

        if (! $w || WorkshopPhase::of($w) === 'ended') {
            return back()->with('error', 'لا يمكن إلغاء التسجيل في ورشة منتهية.');
        }

        DB::table('workshop_registrations')
            ->where('workshop_id', $workshop)->where('user_id', auth()->id())
            ->where('status', 'registered')
            ->update(['status' => 'cancelled', 'updated_at' => now()]);

        return back()->with('status', 'تم إلغاء تسجيلك.');
    }

    /** يقبل ID مباشرة أو أي رابط يوتيوب (watch / youtu.be / embed / shorts) */
    private function extractYoutubeId(?string $value): ?string
    {
        if (! $value) {
            return null;
        }
        if (preg_match('~(?:v=|youtu\.be/|embed/|shorts/)([A-Za-z0-9_-]{11})~', $value, $m)) {
            return $m[1];
        }
        return preg_match('/^[A-Za-z0-9_-]{11}$/', trim($value)) ? trim($value) : null;
    }



    
}
