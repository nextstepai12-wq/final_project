<?php

namespace App\Http\Controllers;

use App\Models\Scholarship;
use App\Models\University;
use Illuminate\Http\Request;

class ScholarshipController extends Controller
{
    /**
     * Display a listing of active scholarships.
     */
    public function index(Request $request)
    {
        $query = Scholarship::with(['university', 'major', 'faculty', 'deanship'])
            ->where('is_active', true);

        // Filter by level / academic degree
        if ($request->filled('level') && $request->level !== 'all') {
            $query->where('type', 'like', '%' . $request->level . '%');
        }

        // Filter by country
        if ($request->filled('country') && $request->country !== 'all') {
            $query->where('country', $request->country);
        }

        // Search by keyword
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('university', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('major', function ($m) use ($search) {
                      $m->where('title', 'like', "%{$search}%");
                  });
            });
        }

        $allScholarships = $query->latest()->get();

        $internalScholarships = $allScholarships->where('is_external', false);
        $externalScholarships = $allScholarships->where('is_external', true);

        return view('pages.scholarships', compact(
            'internalScholarships',
            'externalScholarships'
        ));
    }

    /**
     * Return JSON details for the modal / API.
     */
    public function show(Scholarship $scholarship)
    {
        $scholarship->load(['university', 'major', 'faculty', 'deanship']);

        if (request()->wantsJson() || request()->ajax()) {
            return response()->json([
                'id' => $scholarship->id,
                'title' => $scholarship->title,
                'institution' => $scholarship->university?->name ?? 'منحة دولية',
                'logo' => $scholarship->university?->logo ?? $scholarship->cover_image,
                'level' => $scholarship->type,
                'funding' => $scholarship->discount_percentage >= 100 
                    ? '100% تغطية للرسوم' 
                    : ($scholarship->discount_percentage > 0 ? "خصم {$scholarship->discount_percentage}%" : 'تمويل جزئي'),
                'meta' => ($scholarship->university?->name ? $scholarship->university->name . ' • ' : '') . 
                          ($scholarship->major?->title ?? $scholarship->type),
                'min_score' => $scholarship->min_score,
                'max_score' => $scholarship->max_score,
                'note' => $scholarship->description ?? 'منحة للطلاب المتفوقين والراغبين في متابعة مسيرتهم الأكاديمية.',
                'apply_url' => $scholarship->apply_url ?: route('register'),
                'deadline' => $scholarship->deadline,
                'is_external' => $scholarship->is_external,
            ]);
        }

        return redirect()->route('scholarships.index');
    }
}
