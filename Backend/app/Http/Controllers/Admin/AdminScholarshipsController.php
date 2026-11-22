<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use Illuminate\Http\Request;

class AdminScholarshipsController extends Controller
{
    /**
     * 1. واجهة أدمن المنصة: استعراض جميع المنح مع زر النشر / الإخفاء
     */
    public function adminIndex()
    {
        $scholarships = Scholarship::latest()->paginate(15);
        $totalCount    = Scholarship::count();
        $activeCount   = Scholarship::where('is_active', true)->count();
        $pendingCount  = Scholarship::where('is_active', false)->count();

        return view('admin.admin-scholarships', compact(
            'scholarships',
            'totalCount',
            'activeCount',
            'pendingCount'
        ));
    }

    /**
     * 2. زر أدمن المنصة: تبديل حالة المنحة بين «سماح بالنشر» و «إخفاء»
     */
    public function toggleStatus(Scholarship $scholarship)
    {
        $scholarship->update([
            'is_active' => !$scholarship->is_active
        ]);

        $statusText = $scholarship->is_active ? 'تم نشر المنحة وتفعيل ظهورها للطلاب بنجاح' : 'تم إخفاء المنحة بنجاح';

        return back()->with('success', $statusText);
    }

    /**
     * 3. واجهة أدمن المنح: صفحة تعبئة المنحة الدراسية
     */
    public function create()
    {
        return view('scholarship-admin.create');
    }

    /**
     * 4. حفظ المنحة من قِبل أدمن المنح: تُحفظ دائماً بحالة (is_active = false)
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'               => 'required|string|max:255',
            'provider'            => 'nullable|string|max:255',
            'country'             => 'required|string|max:100',
            'location'            => 'nullable|string|max:255',
            'type'                => 'required|string',
            'discount_percentage' => 'nullable|numeric|min:0|max:100',
            'min_score'           => 'nullable|numeric|min:0|max:100',
            'max_score'           => 'nullable|numeric|min:0|max:100',
            'deadline'            => 'nullable|date',
            'apply_url'           => 'required|url',
            'description'         => 'required|string',
            'benefits'            => 'nullable|string',
            'eligibility'         => 'nullable|string',
            'documents'           => 'nullable|string',
        ]);

        // تحويل النصوص متعددة الأسطر إلى مصفوفات JSON
        $splitLines = fn($text) => $text ? array_values(array_filter(array_map('trim', explode("\n", $text)))) : [];

        Scholarship::create([
            'title'               => $validated['title'],
            'provider'            => $validated['provider'] ?? 'جهة مانحة معتمدة',
            'country'             => $validated['country'],
            'location'            => $validated['location'] ?? $validated['country'],
            'type'                => $validated['type'],
            'discount_percentage' => $validated['discount_percentage'] ?? 100,
            'min_score'           => $validated['min_score'] ?? 0,
            'max_score'           => $validated['max_score'] ?? 100,
            'deadline'            => $validated['deadline'] ?? null,
            'apply_url'           => $validated['apply_url'],
            'description'         => $validated['description'],
            'benefits'            => $splitLines($validated['benefits'] ?? ''),
            'eligibility'         => $splitLines($validated['eligibility'] ?? ''),
            'documents'           => $splitLines($validated['documents'] ?? ''),
            'is_active'           => false, // 🔒 تحفظ دائماً غير نشطة بانتظار موافقة أدمن المنصة
        ]);

        return back()->with('success', 'تم إرسال المنحة بنجاح! تم حفظها كمسودة وستظهر للطلاب فور موافقة أدمن المنصة على النشر.');
    }

    /**
     * 5. حذف منحة (اختياري للأدمن)
     */
    public function destroy(Scholarship $scholarship)
    {
        $scholarship->delete();
        return back()->with('success', 'تم حذف المنحة بنجاح');
    }
}
