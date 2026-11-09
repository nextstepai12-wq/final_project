<?php

namespace App\Http\Controllers;

use App\Models\StudentArticle;

class PublicArticleController extends Controller
{
    private const CATEGORIES = [
        'ai-tech'      => 'الذكاء الاصطناعي والتقنية',
        'scholarships' => 'المنح والقبول الجامعي',
        'career'       => 'سوق العمل والمهارات',
        'student-tips' => 'نصائح وتجارب طلابية',
        'tools'        => 'أدوات ودراسات حالة',
    ];

    public function index()
    {
        $articles = StudentArticle::approved()
            ->with('author:id,name')
            ->latest()
            ->get()
            ->map(fn ($a) => [
                'id'           => $a->id,
                'title'        => $a->title,
                'category'     => $a->category,
                'categoryName' => self::CATEGORIES[$a->category] ?? 'مقال أكاديمي',
                'excerpt'      => $a->summary,
                'cover'        => $a->image_url,
                'readTime'     => $a->read_minutes . ' دقائق',
                'date'         => $a->created_at?->format('Y-m-d'),
                'author'       => $a->author?->name ?? 'كاتب في NextStep',
                'authorRole'   => 'طالب في منصة NextStep AI',
                'content'      => $a->content ?: '<p>' . e($a->summary) . '</p>',
            ]);

        return view('articles', ['studentArticles' => $articles]);
    }
}
