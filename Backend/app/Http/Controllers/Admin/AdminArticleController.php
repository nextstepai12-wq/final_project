<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudentArticle;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
class AdminArticleController extends Controller
{
    private const ALLOWED_TAGS = '<h3><p><strong><em><b><i><ul><ol><li><br>';

    public const CATEGORIES = [
        'ai-tech'      => 'الذكاء الاصطناعي والتقنية',
        'scholarships' => 'المنح الدراسية والقبول',
        'career'       => 'سوق العمل والمهارات',
        'student-tips' => 'نصائح وتجارب طلابية',
        'tools'        => 'أدوات ودراسات حالة',
    ];

    public function index(Request $request)
    {
        $tab      = $request->query('tab', 'all');
        $category = $request->query('category', 'all');
        $source   = $request->query('source', 'all');
        $status   = $request->query('status', 'all');
        $q        = trim((string) $request->query('q', ''));

        if (! in_array($tab, ['all', 'pending', 'platform', 'student'], true)) {
            $tab = 'all';
        }
        if (! in_array($source, ['all', 'platform', 'student'], true)) {
            $source = 'all';
        }
        if (! in_array($status, ['all', 'pending', 'approved', 'rejected'], true)) {
            $status = 'all';
        }
        if ($category !== 'all' && ! array_key_exists($category, self::CATEGORIES)) {
            $category = 'all';
        }

        // مؤشرات KPI + عدادات التبويبات (استعلام واحد)
        $stats = StudentArticle::selectRaw("
                COUNT(*) AS total,
                COUNT(*) FILTER (WHERE status = 'pending') AS pending,
                COUNT(*) FILTER (WHERE source = 'platform') AS platform,
                COUNT(*) FILTER (WHERE source = 'student' AND status = 'approved') AS student_approved,
                COUNT(*) FILTER (WHERE status = 'rejected') AS rejected
            ")->first();

        $articles = StudentArticle::with('author:id,name,email')
            // التبويب
            ->when($tab === 'pending',  fn ($x) => $x->where('status', 'pending'))
            ->when($tab === 'platform', fn ($x) => $x->where('source', 'platform'))
            ->when($tab === 'student',  fn ($x) => $x->where('source', 'student')->where('status', 'approved'))
            // القوائم المنسدلة
            ->when($category !== 'all', fn ($x) => $x->where('category', $category))
            ->when($source !== 'all',   fn ($x) => $x->where('source', $source))
            ->when($status !== 'all',   fn ($x) => $x->where('status', $status))
            // البحث
            ->when($q !== '', function ($x) use ($q) {
                $like = '%' . str_replace(['%', '_'], ['\%', '\_'], $q) . '%';
                $x->where(fn ($w) => $w->where('title', 'ilike', $like)
                    ->orWhere('summary', 'ilike', $like)
                    ->orWhere('author_name', 'ilike', $like)
                    ->orWhereHas('author', fn ($a) => $a->where('name', 'ilike', $like)));
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.admin-articles', [
            'articles'    => $articles,
            'stats'       => $stats,
            'tab'         => $tab,
            'status'      => $status,
            'source'      => $source,
            'category'    => $category,
            'q'           => $q,
            'categories'  => self::CATEGORIES,
            'allowedTags' => self::ALLOWED_TAGS,
        ]);
    }

    /** كتابة ونشر مقال رسمي للمنصة */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'category'    => ['required', Rule::in(array_keys(self::CATEGORIES))],
            'author_name' => ['required', 'string', 'max:255'],
            'read_time'   => ['required', 'string', 'max:50'],
            'cover_url'   => ['nullable', 'url', 'max:500'],
            'summary'     => ['required', 'string', 'max:500'],
            'content'     => ['required', 'string', 'max:20000'],
        ]);

        // تحويل النص العادي إلى فقرات HTML آمنة (يتم الهروب أولاً ثم التنسيق)
        $paragraphs = preg_split('/\R{2,}/', trim($data['content']));
        $html = collect($paragraphs)
            ->map(fn ($p) => '<p>' . nl2br(e(trim($p))) . '</p>')
            ->implode('');

       $slug = Str::slug($data['title']) ?: 'article';
$slug .= '-' . Str::lower(Str::random(6));
StudentArticle::create([
    'user_id'     => auth()->id(),
    'title'       => $data['title'],
    'slug'        => $slug,
    'category'    => $data['category'],
    'summary'     => $data['summary'],
    'content'     => $html,
    'source'      => 'platform',
    'author_name' => $data['author_name'],
    'author_role' => 'مقال رسمي للمنصة',
    'read_time'   => $data['read_time'],
    'cover_url'   => $data['cover_url'] ?? null,
    'status'      => 'approved',
    'reviewed_by' => auth()->id(),
    'reviewed_at' => now(),
]);

        return back()->with('success', 'تم نشر المقال الرسمي بنجاح في المنصة وصفحات الطلاب.');
    }

    public function approve(StudentArticle $article)
    {
        $article->update([
            'status'           => 'approved',
            'rejection_reason' => null,
            'reviewed_by'      => auth()->id(),
            'reviewed_at'      => now(),
        ]);

        return back()->with('success', 'تم اعتماد المقال ونشره للعامة.');
    }

    public function reject(Request $request, StudentArticle $article)
    {
        $data = $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $article->update([
            'status'           => 'rejected',
            'rejection_reason' => $data['rejection_reason'],
            'reviewed_by'      => auth()->id(),
            'reviewed_at'      => now(),
        ]);

        return back()->with('success', 'تم رفض المقال وإبلاغ الطالب بالسبب.');
    }

    public function destroy(StudentArticle $article)
    {
        $article->delete();

        return back()->with('success', 'تم حذف المقال نهائياً.');
    }

    public function export()
    {
        $rows = StudentArticle::with('author:id,name')->latest()->get();

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['ID', 'العنوان', 'الكاتب', 'التصنيف', 'المصدر', 'الحالة', 'تاريخ النشر/الإرسال']);
            foreach ($rows as $a) {
                fputcsv($out, [
                    $a->id,
                    $a->title,
                    $a->author_name ?: $a->author?->name,
                    self::CATEGORIES[$a->category] ?? $a->category,
                    $a->source === 'platform' ? 'المنصة' : 'طالب',
                    $a->status,
                    $a->created_at?->format('Y-m-d H:i'),
                ]);
            }
            fclose($out);
        }, 'NextStep_Articles_' . now()->format('Y-m-d') . '.csv');
    }
}
