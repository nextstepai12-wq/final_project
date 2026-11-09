<?php

namespace App\Http\Controllers;

use App\Models\CareerJob;
use App\Models\JobSource;
use Illuminate\Http\Request;

class PublicJobController extends Controller
{
    public function index(Request $request)
    {
        $q      = trim((string) $request->query('q', ''));
        $mode   = $request->query('mode', 'all');
        $source = $request->query('source', 'all');
        $exp    = $request->query('exp', 'all');
        $loc    = $request->query('loc', 'all');

        if (! in_array($mode, ['all', 'remote', 'onsite', 'hybrid', 'internship'], true)) {
            $mode = 'all';
        }

        $jobs = CareerJob::visible()
    ->with('skills:id,name,name_ar,name_en')
    
            ->when($q !== '', function ($x) use ($q) {
                $like = '%' . str_replace(['%', '_'], ['\%', '\_'], $q) . '%';
                $x->where(fn ($w) => $w->where('title', 'ilike', $like)
                    ->orWhere('company_name', 'ilike', $like));
            })
            ->when(in_array($mode, ['remote', 'onsite', 'hybrid'], true),
                fn ($x) => $x->where('workplace_type', $mode))
            ->when($mode === 'internship', fn ($x) => $x->where(fn ($w) =>
                $w->where('employment_type', 'ilike', '%intern%')
                  ->orWhere('employment_type', 'ilike', '%training%')))
            ->when($source !== 'all', fn ($x) => $x->where('source_id', (int) $source))
            ->when($exp !== 'all', fn ($x) => $x->where('experience_level', $exp))
            ->when($loc !== 'all', fn ($x) => $x->where('country', $loc))
            ->orderByDesc('source_posted_at')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $base = CareerJob::visible();
        $stats = [
            'total'      => (clone $base)->count(),
            'remote'     => (clone $base)->where('workplace_type', 'remote')->count(),
            'internship' => (clone $base)->where(fn ($w) =>
                $w->where('employment_type', 'ilike', '%intern%')
                  ->orWhere('employment_type', 'ilike', '%training%'))->count(),
            'companies'  => (clone $base)->whereNotNull('company_name')
                                ->distinct()->count('company_name'),
        ];

        $sources = JobSource::where('is_active', true)->orderBy('name')->get(['id', 'name']);
        $levels  = (clone $base)->whereNotNull('experience_level')
                       ->distinct()->orderBy('experience_level')->pluck('experience_level');
        $places  = (clone $base)->whereNotNull('country')
                       ->distinct()->orderBy('country')->limit(40)->pluck('country');

        return view('jobs.index', compact(
            'jobs', 'q', 'mode', 'source', 'exp', 'loc', 'stats', 'sources', 'levels', 'places'
        ));
    }
}
