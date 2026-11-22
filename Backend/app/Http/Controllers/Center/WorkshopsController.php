<?php

namespace App\Http\Controllers\Center;

use App\Support\WorkshopPhase;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WorkshopsController extends CenterController
{
    private function rules(): array
    {
        return [
            'title'           => ['required', 'string', 'max:255'],
            'description'     => ['nullable', 'string', 'max:5000'],
            'category'        => ['nullable', 'string', 'max:100'],
            'level'           => ['nullable', 'in:مبتدئ,متوسط,متقدم,كافة المستويات'],
            'instructor_name' => ['nullable', 'string', 'max:150'],
            'instructor_role' => ['nullable', 'string', 'max:150'],
            'thumbnail'       => ['nullable', 'string', 'max:500'],
            'delivery_mode'   => ['required', 'in:onsite,online,hybrid'],
            'location'        => ['nullable', 'string', 'max:255'],
            // رابط البث إجباري للأونلاين والهجين
            'meeting_url'     => ['required_if:delivery_mode,online,hybrid', 'nullable', 'url', 'max:500'],
            'starts_at'       => ['required', 'date', 'after:now'],
            'ends_at'         => ['nullable', 'date', 'after:starts_at'],
            'capacity'        => ['nullable', 'integer', 'min:1', 'max:100000'],
            // محاور الورشة: الفورم بيرسلها كـ topics[] (حقل لكل محور)
            'topics'          => ['nullable', 'array', 'max:20'],
            'topics.*'        => ['nullable', 'string', 'max:150'],
            // youtube_id و duration مش هون: الأدمن بيضيف التسجيل بعد انتهاء الورشة
        ];
    }

    private function encodeTopics(?array $topics): ?string
    {
        $clean = array_values(array_filter(array_map('trim', $topics ?? []), fn ($t) => $t !== ''));
        return $clean ? json_encode($clean, JSON_UNESCAPED_UNICODE) : null;
    }

    private function mine(int $id)
    {
        $w = DB::table('workshops')->where('id', $id)->where('center_id', $this->center()->id)->first();
        abort_if(! $w, 404);
        return $w;
    }

    private function uniqueSlug(string $title): string
    {
        $base = trim(preg_replace('/[^\p{L}\p{N}]+/u', '-', $title), '-') ?: 'workshop';
        $base = mb_strtolower(mb_substr($base, 0, 120));
        $slug = $base;
        $i = 2;
        while (DB::table('workshops')->where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }

    public function index()
    {
        $center = $this->center();

        $workshops = DB::table('workshops as w')
            ->leftJoin('workshop_registrations as r', function ($j) {
                $j->on('r.workshop_id', '=', 'w.id')->where('r.status', 'registered');
            })
            ->where('w.center_id', $center->id)
            ->groupBy('w.id')
            ->select('w.*', DB::raw('count(r.id) as registered_count'))
            ->orderByDesc('w.starts_at')
            ->simplePaginate(20);

        return view('center.workshops', compact('center', 'workshops'));
    }

    public function create()
    {
        return view('center.workshops-form', ['workshop' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data   = $request->validate($this->rules());
        $center = $this->center();

        $data['topics'] = $this->encodeTopics($data['topics'] ?? null);

        $send = $request->input('submit_action') === 'review'
            && auth()->user()->hasCenterPermission('workshops.submit');

        DB::table('workshops')->insert($data + [
            'center_id'  => $center->id,
            'source'     => 'center',
            'slug'       => $this->uniqueSlug($data['title']),
            'price'      => 0,
            'currency'   => 'ILS',
            'status'     => $send ? 'pending_review' : 'draft',
            'created_by' => auth()->id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('center.workshops')->with('status',
            $send ? 'تم إرسال الورشة للإدارة للمراجعة.' : 'تم حفظ الورشة كمسودة.');
    }

    public function edit(int $workshop)
    {
        return view('center.workshops-form', ['workshop' => $this->mine($workshop)]);
    }

    public function update(Request $request, int $workshop): RedirectResponse
    {
        $w = $this->mine($workshop);

        if (in_array($w->status, ['cancelled', 'pending_review'], true)) {
            return back()->with('error', 'لا يمكن تعديل ورشة ملغاة أو قيد المراجعة.');
        }
        // تعديل ورشة منتهية كان رح يرجعها للمراجعة ويخفي التسجيل
        if (WorkshopPhase::of($w) === 'ended') {
            return back()->with('error', 'لا يمكن تعديل ورشة منتهية.');
        }

      $rules = $this->rules();
      if ($request->filled('starts_at')
    && \Carbon\Carbon::parse($request->input('starts_at'))->eq(\Carbon\Carbon::parse($w->starts_at))) {
    $rules['starts_at'] = ['required', 'date'];
}
$data = $request->validate($rules);
        $data['topics'] = $this->encodeTopics($data['topics'] ?? null);

        $send = $request->input('submit_action') === 'review'
            && $w->status === 'draft'
            && auth()->user()->hasCenterPermission('workshops.submit');

        // تعديل ورشة منشورة يعيدها للمراجعة، والإرسال يحوّل المسودة
        $status = $send
            ? 'pending_review'
            : ($w->status === 'published' ? 'pending_review' : $w->status);

        DB::table('workshops')->where('id', $w->id)
            ->update($data + ['status' => $status, 'updated_at' => now()]);

        return redirect()->route('center.workshops')->with('status',
            $send ? 'تم إرسال الورشة للإدارة للمراجعة.' : 'تم تحديث الورشة.');
    }

    public function submit(int $workshop): RedirectResponse
    {
        $w = $this->mine($workshop);

        if ($w->status !== 'draft') {
            return back()->with('error', 'الورشة ليست مسودة.');
        }
        if (! auth()->user()->hasCenterPermission('workshops.submit')) {
            abort(403);
        }
        if (WorkshopPhase::of($w) === 'ended') {
            return back()->with('error', 'انتهى موعد هذه الورشة، عدّلي الموعد أولاً.');
        }
        // إشعار فوري لأدمن المنصة بطلب المراجعة
        $adminId = DB::table('users')->where('role', 'admin')->value('id');
        if ($adminId) {
            \App\Models\UserNotification::notify(
                $adminId,
                'center',
                'طلب مراجعة ورشة عمل جديدة 🔔',
                'قام مركز «' . $this->center()->name . '» بتقديم ورشة «' . $w->title . '» بانتظار الاعتماد والنشر.',
                url('/admin/workshops?status=pending_review')
            );
        }
        DB::table('workshops')->where('id', $w->id)->update([
            'status' => 'pending_review', 'updated_at' => now(),
        ]);

        return back()->with('status', 'تم إرسال الورشة للإدارة للمراجعة.');
    }

    public function destroy(Request $request, int $workshop): RedirectResponse
    {
        $w = $this->mine($workshop);

        if ($w->status === 'cancelled') {
            return back()->with('error', 'الورشة ملغاة مسبقاً.');
        }

        $data = $request->validate(['reason' => ['nullable', 'string', 'max:500']]);

        // التسجيلات (workshop_registrations) ما بنلمسها: تبقى registered
        DB::table('workshops')->where('id', $w->id)->update([
            'status'              => 'cancelled',
            'cancelled_by_type'   => 'center',
            'cancellation_reason' => $data['reason'] ?? null,
            'cancelled_at'        => now(),
            'updated_at'          => now(),
        ]);

        return back()->with('status', 'تم إلغاء الورشة.');
    }

    public function registrations(int $workshop)
    {
        $w = $this->mine($workshop);

        $registrations = DB::table('workshop_registrations')
            ->where('workshop_id', $w->id)
            ->where('status', 'registered')
            ->orderByDesc('created_at')
            ->get();

        return view('center.workshop-registrations', [
            'workshop'      => $w,
            'registrations' => $registrations,
        ]);
    }

    /** إعادة ورشة ألغاها المركز نفسه إلى مسودة */
    public function reopen(int $workshop): RedirectResponse
    {
        $w = $this->mine($workshop);

        if ($w->status !== 'cancelled' || $w->cancelled_by_type !== 'center') {
            return back()->with('error', 'لا يمكن إعادة هذه الورشة.');
        }

        DB::table('workshops')->where('id', $w->id)->update([
            'status' => 'draft', 'cancelled_by_type' => null,
            'cancellation_reason' => null, 'cancelled_at' => null, 'updated_at' => now(),
        ]);

        return back()->with('status', 'تمت إعادة الورشة كمسودة، عدّليها وأرسليها للمراجعة.');
    }
}
