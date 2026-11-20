<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PublicWorkshopController extends Controller
{
    /** الورشات القادمة + الورشات المسجلة (اللي إلها فيديو) */
    public function index(Request $request)
    {
        $rows = DB::table('workshops as w')
            ->leftJoin('centers as c', 'c.id', '=', 'w.center_id')
            ->leftJoin('workshop_registrations as r', function ($j) {
                $j->on('r.workshop_id', '=', 'w.id')->where('r.status', 'registered');
            })
            ->where('w.status', 'published')
            ->where(function ($q) {
                $q->where('w.starts_at', '>=', now())
                  ->orWhereNotNull('w.youtube_id');
            })
            ->groupBy('w.id', 'c.name')
            ->select(
                'w.*',
                DB::raw("coalesce(c.name, 'منصة NextStep') as organizer_name"),
                DB::raw('count(r.id) as registered_count')
            )
            ->get();

        $registeredIds = auth()->check()
            ? DB::table('workshop_registrations')
                ->where('user_id', auth()->id())->where('status', 'registered')
                ->pluck('workshop_id')->all()
            : [];

        $rows->transform(function ($w) {
            $start = Carbon::parse($w->starts_at);
            $w->is_upcoming = $start->gte(now());
            $w->topics_list = $w->topics ? (json_decode($w->topics, true) ?: []) : [];
            $w->video_id    = $this->extractYoutubeId($w->youtube_id);
          $w->thumb_url = $w->thumbnail
    ? (Str::startsWith($w->thumbnail, ['http://', 'https://']) ? $w->thumbnail : asset('storage/' . ltrim($w->thumbnail, '/')))
    : ($w->video_id ? "https://img.youtube.com/vi/{$w->video_id}/maxresdefault.jpg" : null);
            $w->date_label  = $start->translatedFormat('l j F Y • h:i A');
            return $w;
        });

        // القادمة أولاً (الأقرب فالأبعد) ثم المسجلة (الأحدث فالأقدم)
        [$upcoming, $past] = $rows->partition(fn ($w) => $w->is_upcoming);
        $workshops = $upcoming->sortBy('starts_at')->merge($past->sortByDesc('starts_at'))->values();

        // بيانات الـ JS للنوافذ (تفاصيل / فيديو)
        $wsData = $workshops->mapWithKeys(fn ($w) => [$w->id => [
            'id'             => $w->id,
            'title'          => $w->title,
            'desc'           => $w->description,
            'category'       => $w->category,
            'level'          => $w->level,
            'instructor'     => $w->instructor_name,
            'role'           => $w->instructor_role,
            'organizer'      => $w->organizer_name,
            'location'       => $w->location,
            'mode'           => $w->delivery_mode,
            'date'           => $w->date_label,
            'duration'       => $w->duration,
            'topics'         => $w->topics_list,
            'upcoming'       => $w->is_upcoming,
            'video_id'       => $w->video_id,
            'capacity'       => $w->capacity,
            'registered'     => (int) $w->registered_count,
            'is_registered'  => in_array($w->id, $registeredIds),
            'full'           => $w->capacity && $w->registered_count >= $w->capacity,
            'register_url'   => route('workshops.register', $w->id),
            'cancel_url'     => route('workshops.cancel', $w->id),
        ]]);

        $categories = $workshops->pluck('category')->filter()->unique()->values();

        return view('workshops', compact('workshops', 'registeredIds', 'wsData', 'categories'));
    }

    public function show(string $slug)
    {
        $workshop = DB::table('workshops as w')
            ->leftJoin('centers as c', 'c.id', '=', 'w.center_id')
            ->where('w.slug', $slug)
            ->where('w.status', 'published')
            ->select('w.*', DB::raw("coalesce(c.name, 'منصة NextStep') as organizer_name"))
            ->first();

        abort_if(! $workshop, 404);

        $registeredCount = DB::table('workshop_registrations')
            ->where('workshop_id', $workshop->id)->where('status', 'registered')->count();

        $isRegistered = auth()->check() && DB::table('workshop_registrations')
            ->where('workshop_id', $workshop->id)->where('user_id', auth()->id())
            ->where('status', 'registered')->exists();

        return view('workshops.show', compact('workshop', 'registeredCount', 'isRegistered'));
    }

    public function register(int $workshop): RedirectResponse
    {
        $w = DB::table('workshops')->where('id', $workshop)
            ->where('status', 'published')->where('starts_at', '>=', now())->first();

        if (! $w) {
            return back()->with('error', 'هذه الورشة غير متاحة للتسجيل.');
        }

        if ($w->capacity) {
            $count = DB::table('workshop_registrations')
                ->where('workshop_id', $w->id)->where('status', 'registered')->count();
            if ($count >= $w->capacity) {
                return back()->with('error', 'اكتمل عدد المقاعد.');
            }
        }
$user  = auth()->user();
$major = null; 

DB::table('workshop_registrations')->updateOrInsert(
    ['workshop_id' => $w->id, 'user_id' => $user->id],
    [
        'status'        => 'registered',
        'student_name'  => $user->name,
        'student_email' => $user->email,
        'student_major' => $major,
        'updated_at'    => now(),
        'created_at'    => now(),
    ]
);
        return back()->with('status', 'تم تسجيلك في الورشة.');
    }

    public function cancel(int $workshop): RedirectResponse
    {
        DB::table('workshop_registrations')
            ->where('workshop_id', $workshop)->where('user_id', auth()->id())
            ->update(['status' => 'cancelled', 'updated_at' => now()]);

        return back()->with('status', 'تم إلغاء تسجيلك.');
    }

    /** يقبل ID مباشرة أو أي رابط يوتيوب (watch / youtu.be / embed) */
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
