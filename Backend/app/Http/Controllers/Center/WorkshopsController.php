<?php

namespace App\Http\Controllers\Center;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class WorkshopsController extends CenterController
{
    private function rules(): array
    {
        return [
            'title'           => ['required', 'string', 'max:255'],
            'description'     => ['nullable', 'string', 'max:5000'],
            'category'        => ['nullable', 'string', 'max:100'],
            'instructor_name' => ['nullable', 'string', 'max:150'],
            'delivery_mode'   => ['required', 'in:onsite,online,hybrid'],
            'location'        => ['nullable', 'string', 'max:255'],
            'meeting_url'     => ['nullable', 'url', 'max:500'],
            'starts_at'       => ['required', 'date', 'after:now'],
            'ends_at'         => ['nullable', 'date', 'after:starts_at'],
            'capacity'        => ['nullable', 'integer', 'min:1', 'max:100000'],
        ];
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
    $data = $request->validate($this->rules());
    $center = $this->center();

$send = $request->input('submit_action') === 'review'
        && auth()->user()->hasCenterPermission('workshops.submit');
    $status = $send ? 'pending_review' : 'draft';

    DB::table('workshops')->insert($data + [
        'center_id'  => $center->id,
        'source'     => 'center',
        'slug'       => $this->uniqueSlug($data['title']),
        'price'      => 0,
        'currency'   => 'ILS',
        'status'     => $status,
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
$data = $request->validate($this->rules());

$send = $request->input('submit_action') === 'review'
        && $w->status === 'draft'
        && auth()->user()->hasCenterPermission('workshops.submit');

// تعديل ورشة منشورة يعيدها للمراجعة، والإرسال يحوّل المسودة
$status = $send ? 'pending_review' : ($w->status === 'published' ? 'pending_review' : $w->status);

DB::table('workshops')->where('id', $w->id)->update($data + ['status' => $status, 'updated_at' => now()]);

return redirect()->route('center.workshops')->with('status',
    $send ? 'تم إرسال الورشة للإدارة للمراجعة.' : 'تم تحديث الورشة.');
    }

    public function submit(int $workshop): RedirectResponse
    {
        $w = $this->mine($workshop);

        if ($w->status !== 'draft') {
            return back()->with('error', 'الورشة ليست مسودة.');
        }

        DB::table('workshops')->where('id', $w->id)->update(['status' => 'pending_review', 'updated_at' => now()]);

        return back()->with('status', 'تم إرسال الورشة للإدارة للمراجعة.');
    }

    public function destroy(int $workshop): RedirectResponse
    {
        $w = $this->mine($workshop);

        DB::table('workshops')->where('id', $w->id)->update(['status' => 'cancelled', 'updated_at' => now()]);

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
}
