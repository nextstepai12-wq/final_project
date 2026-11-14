<?php

namespace App\Http\Controllers;

use App\Models\Major;
use App\Models\RecommendationResult;
use App\Models\Scholarship;
use App\Models\StudentArticle;
use App\Models\University;
use Illuminate\Http\Request;
use App\Models\TrainingCourse;
use App\Models\CareerJob;
class FavoritesController extends Controller
{
    private const FAVORITE_TYPES = [
        'university' => University::class,
        'major' => Major::class,
        'scholarship' => Scholarship::class,
        'article' => StudentArticle::class,
        'course' => TrainingCourse::class,
        'job' => CareerJob::class,
    ];

    public function index(Request $request)
    {
        $favorites = $request->user()->favorites()->latest()->get();

        $loadFavorites = function (string $type, string $modelClass) use ($favorites) {
            $records = $modelClass::query()
                ->whereIn('id', $favorites->where('favorite_type', $type)->pluck('favorite_id'))
                ->get()
                ->keyBy('id');

            return $favorites->where('favorite_type', $type)
                ->map(fn ($favorite) => $records->get($favorite->favorite_id))
                ->filter()
                ->values();
        };
$trainingCourses = $loadFavorites('course', TrainingCourse::class);
$jobs = $loadFavorites('job', CareerJob::class);
        $universities = $loadFavorites('university', University::class);
        $majors = $loadFavorites('major', Major::class);
        $scholarships = $loadFavorites('scholarship', Scholarship::class);
       // $articles = $loadFavorites('article', StudentArticle::class);
$articles = $loadFavorites('article', StudentArticle::class);

        $majorMatches = RecommendationResult::query()
            ->where('user_id', $request->user()->id)
            ->whereIn('major_id', $majors->pluck('id'))
            ->orderByDesc('created_at')
            ->get(['major_id', 'match_percentage'])
            ->unique('major_id')
            ->pluck('match_percentage', 'major_id');

    


        return view('student.favorites', compact(
    'universities',
    'majors',
    'scholarships',
    'articles',
    'majorMatches',
    'trainingCourses',
    'jobs'
));
    }

    public function store(Request $request, string $type, int $id)
    {
        $modelClass = self::FAVORITE_TYPES[$type] ?? abort(404);
        $modelClass::query()->findOrFail($id);

        $request->user()->favorites()->firstOrCreate([
            'favorite_type' => $type,
            'favorite_id' => $id,
        ]);

        return back()->with('success', 'تمت إضافة العنصر إلى المفضلة.');
    }

    public function destroy(Request $request, string $type, int $id)
    {
        abort_unless(array_key_exists($type, self::FAVORITE_TYPES), 404);

        $request->user()->favorites()
            ->where('favorite_type', $type)
            ->where('favorite_id', $id)
            ->delete();

        return back()->with('success', 'تمت إزالة العنصر من المفضلة.');
    }


public function toggle(Request $request, string $type, int $id)
{
    $modelClass = self::FAVORITE_TYPES[$type] ?? abort(404);
    $modelClass::query()->findOrFail($id);

    $existing = $request->user()->favorites()
        ->where('favorite_type', $type)
        ->where('favorite_id', $id);

    if ($existing->exists()) {
        $existing->delete();
        $favorited = false;
    } else {
        $request->user()->favorites()->create([
            'favorite_type' => $type,
            'favorite_id'   => $id,
        ]);
        $favorited = true;
    }

    return response()->json(['status' => 'success', 'favorited' => $favorited]);
}

public function toggleItem(Request $request, string $type, int $id)
{
    $modelClass = self::FAVORITE_TYPES[$type] ?? abort(404);
    $modelClass::query()->findOrFail($id);

    $existing = $request->user()->favorites()
        ->where('favorite_type', $type)
        ->where('favorite_id', $id);

    if ($existing->exists()) {
        $existing->delete();
        $favorited = false;
    } else {
        $request->user()->favorites()->create([
            'favorite_type' => $type,
            'favorite_id'   => $id,
        ]);
        $favorited = true;
    }

    return response()->json(['status' => 'success', 'favorited' => $favorited]);
}
}
