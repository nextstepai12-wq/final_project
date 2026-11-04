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
            ->where('is_active', 'true');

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
                  ->orWhere('provider', 'like', "%{$search}%")
                  ->orWhere('location', 'like', "%{$search}%")
                  ->orWhereHas('university', function ($u) use ($search) {
                      $u->where('name', 'like', "%{$search}%");
                  })
                  ->orWhereHas('major', function ($m) use ($search) {
                      $m->where('title', 'like', "%{$search}%");
                  });
            });
        }

        $allScholarships = $query->latest()->get();

        // معدل الطالب لحساب نسبة التوافق
        $studentGpa = auth()->check() && auth()->user()->studentProfile
            ? auth()->user()->studentProfile->gpa
            : null;

        // ✅ جديد: المنح المحفوظة للمستخدم من جدول favorites
        $favoriteIds = auth()->check()
            ? auth()->user()->favorites()
                ->where('favorite_type', 'scholarship')
                ->pluck('favorite_id')
                ->all()
            : [];

        $transformed = $allScholarships->map(function ($item) use ($studentGpa, $favoriteIds) {
            $match = 94;
            if ($studentGpa) {
                if ($studentGpa >= $item->min_score) {
                    $match = min(98, round(88 + (($studentGpa - $item->min_score) / max(1, 100 - $item->min_score)) * 10));
                } else {
                    $match = max(70, round(85 - (($item->min_score - $studentGpa) * 1.5)));
                }
            } elseif ($item->discount_percentage >= 100) {
                $match = 96;
            } elseif ($item->discount_percentage >= 75) {
                $match = 94;
            } else {
                $match = 89;
            }

            $coverage = $item->discount_percentage >= 100
                ? 'تمويل كامل'
                : ($item->discount_percentage > 0 ? 'إعفاء ' . (int)$item->discount_percentage . '%' : 'تمويل جزئي');

            return [
                'id' => (string)$item->id,
                'saved' => in_array($item->id, $favoriteIds), // ✅ جديد
                'title' => $item->title,
                'provider' => $item->provider ?: ($item->university?->name ?? 'NextStep AI'),
                'country' => $item->country ?: ($item->is_external ? 'دولي' : 'فلسطين'),
                'location' => $item->location ?: ($item->is_external ? 'جامعات معتمدة' : 'فلسطين'),
                'category' => $item->is_external ? 'دولية' : 'محلية',
                'degree' => $item->type ?: 'بكالوريوس',
                'field' => $item->major?->title ?: 'جميع التخصصات',
                'deadline' => $item->deadline ?: 'مفتوحة الآن',
                'coverage' => $coverage,
                'discount_percentage' => (float)$item->discount_percentage,
                'match' => $match,
                'status' => $item->is_active ? 'مفتوحة' : 'مغلقة',
                'description' => $item->description ?: 'فرصة أكاديمية متميزة للطلبة المؤهلين.',
                'benefits' => $item->benefits ?: ['إعفاء من الرسوم الدراسية', 'دعم أكاديمي مخصص'],
                'eligibility' => $item->eligibility ?: [
                    $item->min_score ? "معدل لا يقل عن {$item->min_score}%" : 'استيفاء شروط القبول',
                    'الانتظام بالدراسة والحفاظ على المعدل المطلوب'
                ],
                'documents' => $item->documents ?: [
                    'كشف علامات وشهادة مصدقة',
                    'صورة عن الهوية الشخصية'
                ],
                'steps' => $item->steps ?: [
                    'تجهيز المستندات والبيانات',
                    'تقديم الطلب الرسمي',
                    'التدقيق والفرز',
                    'إعلان النتائج النهائية'
                ],
                'applyUrl' => $item->apply_url ?: route('login'),
            ];
        });

        $internalScholarships = $allScholarships->where('is_external', false);
        $externalScholarships = $allScholarships->where('is_external', true);
        $scholarshipsJson = $transformed->values()->all();

        // ✅ معدّل: بس المستخدم المسجّل، بدون جلب طالب عشوائي
        $user = auth()->user();
        $user?->loadMissing('profile.currentMajor', 'profile.highSchoolBranch');

        $profile = $user?->profile;

        $studentName = $user?->name ?? 'زائر';
        $studentMajor = $profile?->currentMajor?->title
            ?? ($profile?->highSchoolBranch?->name ? 'طالب ' . $profile->highSchoolBranch->name : '');

        if ($profile && $profile->avatar_path) {
            $avatarUrl = str_starts_with($profile->avatar_path, 'http')
                ? $profile->avatar_path
                : asset('storage/' . $profile->avatar_path);
        } else {
            $avatarUrl = asset('assets/picture/ahmed.jpeg');
        }

        return view('student.scholarships', compact(
            'allScholarships',
            'internalScholarships',
            'externalScholarships',
            'scholarshipsJson',
            'studentName',
            'studentMajor',
            'avatarUrl',
            'user'
        ));
    }

    /**
     * Return JSON details for the modal / API.
     */
    public function show(Scholarship $scholarship)
    {
        $scholarship->load(['university', 'major', 'faculty', 'deanship']);

        return response()->json([
            'id' => (string)$scholarship->id,
            'title' => $scholarship->title,
            'provider' => $scholarship->provider ?: ($scholarship->university?->name ?? 'منحة دراسية معتمدة'),
            'institution' => $scholarship->university?->name ?? $scholarship->provider ?? 'منحة دراسية معتمدة',
            'logo' => $scholarship->university?->logo ?? $scholarship->cover_image,
            'country' => $scholarship->country,
            'location' => $scholarship->location,
            'level' => $scholarship->type,
            'degree' => $scholarship->type,
            'coverage' => $scholarship->discount_percentage >= 100 ? 'تمويل كامل' : 'إعفاء ' . (int)$scholarship->discount_percentage . '%',
            'funding' => $scholarship->discount_percentage >= 100
                ? '100% تغطية للرسوم'
                : ($scholarship->discount_percentage > 0 ? "خصم {$scholarship->discount_percentage}%" : 'تمويل جزئي'),
            'meta' => ($scholarship->university?->name ? $scholarship->university->name . ' • ' : '') .
                      ($scholarship->major?->title ?? $scholarship->type),
            'min_score' => $scholarship->min_score,
            'max_score' => $scholarship->max_score,
            'benefits' => $scholarship->benefits ?: [],
            'eligibility' => $scholarship->eligibility ?: [],
            'documents' => $scholarship->documents ?: [],
            'steps' => $scholarship->steps ?: [],
            'note' => $scholarship->description ?? 'منحة للطلاب المتفوقين والراغبين في متابعة مسيرتهم الأكاديمية.',
            'description' => $scholarship->description,
            'applyUrl' => $scholarship->apply_url ?: route('login'),
            'deadline' => $scholarship->deadline,
            'is_external' => $scholarship->is_external,
        ]);
    }
}
