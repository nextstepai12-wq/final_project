<?php

namespace App\Http\Controllers;

use App\Models\StudentArticle;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
class StudentArticleController extends Controller
{
    private const ALLOWED_TAGS = '<h3><p><strong><em><b><i><ul><ol><li><br>';

    public function index()
    {
        $articles = StudentArticle::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('student.add-article', compact('articles'));
    }

    public function store(Request $request)
    {
      $data = $request->validate([
    'title'        => ['required', 'string', 'max:200'],
    'category'     => ['required', 'in:ai-tech,scholarships,career,student-tips,tools'],
    'read_minutes' => ['required', 'integer', 'in:3,5,7,10'],
    'preset_cover' => ['nullable', 'in:cover-1,cover-2,cover-3,cover-4'],
    'cover_file'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
    'summary'      => ['required', 'string', 'max:600'],
    'content'      => ['required', 'string', 'max:20000'],
]);

// الأولوية: الصورة المرفوعة ثم الجاهزة
if ($request->hasFile('cover_file')) {
    $path = $request->file('cover_file')->store('article-covers', 'public');
    $imageUrl = Storage::url($path);                       // /storage/article-covers/xxx.jpg
} elseif (! empty($data['preset_cover'])) {
    $imageUrl = asset('images/article-covers/' . $data['preset_cover'] . '.jpg');
} else {
    $imageUrl = null;
}

StudentArticle::create([
    'slug'         => Str::random(12),
    'title'        => $data['title'],
    'category'     => $data['category'],
    'read_minutes' => $data['read_minutes'],
    'image_url'    => $imageUrl,
    'summary'      => $data['summary'],
    'content'      => strip_tags($data['content'], self::ALLOWED_TAGS),
    'user_id'      => auth()->id(),
    'status'       => 'pending',
]);
        return redirect()
            ->route('student.articles.index')
            ->with('success', 'تم إرسال مقالك للمراجعة.');
    }
}
