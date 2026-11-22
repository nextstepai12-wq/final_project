<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CareerJob;
use App\Models\JobAdminReview;
use Illuminate\Http\Request;

class AdminJobsController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'all');

        $query = CareerJob::with('review')->latest('id');

        if ($status === 'hidden') {
            $query->whereHas('review', fn ($r) => $r->where('status', 'hidden'));
        } elseif ($status === 'visible') {
            $query->whereDoesntHave('review', fn ($r) => $r->where('status', 'hidden'));
        }

        $jobs = $query->paginate(20)->withQueryString();

        $totalCount   = CareerJob::count();
        $hiddenCount  = JobAdminReview::where('status', 'hidden')->count();
        $visibleCount = $totalCount - $hiddenCount;

        return view('admin.admin-jobs', compact('jobs', 'totalCount', 'hiddenCount', 'visibleCount', 'status'));
    }
}