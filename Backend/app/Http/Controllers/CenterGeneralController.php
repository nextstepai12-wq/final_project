<?php

namespace App\Http\Controllers;

use App\Models\Center;
use App\Models\CenterCourse;
use App\Models\CenterCourseForm;
use App\Models\CenterEnrollment;
use App\Models\CenterFormSubmission;
use App\Models\CenterReview;
use App\Models\CenterStudent;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class CenterGeneralController extends Controller
{
    /** قيم status المقبولة للعرض العام (عدّلها حسب اللي عندك) */
    private const PUBLIC_STATUSES = ['published'];

    /** كلمات بتعتبر البرنامج "ورشة" (بالـ category أو العنوان) — لحد ما نضيف عمود type */
    private const WORKSHOP_WORDS = ['ورشة', 'ورشات', 'workshop'];

    private function published($q)
    {
        return $q->whereIn('status', self::PUBLIC_STATUSES);
    }

    private function onlyWorkshops($q)
    {
        return $q->where(function ($w) {
            foreach (self::WORKSHOP_WORDS as $word) {
                $w->orWhere('category', 'like', "%{$word}%")
                  ->orWhere('title', 'like', "%{$word}%");
            }
        });
    }

    private function onlyCourses($q)
    {
        return $q->where(function ($w) {
            foreach (self::WORKSHOP_WORDS as $word) {
                $w->where(fn ($x) => $x->whereNull('category')->orWhere('category', 'not like', "%{$word}%"))
                  ->where('title', 'not like', "%{$word}%");
            }
        });
    }

    public function index(Request $request)
    {
        $hasRating = Schema::hasColumn('center_reviews', 'rating');

        $centers = Center::query()
            ->where('status', 'active')
            ->withCount([
                'courses as courses_count' => fn ($q) => $this->published($q),
                'students as students_count',
            ])
            ->when($hasRating, fn ($q) => $q->withAvg('reviews as rating', 'rating'))
            ->when($request->filled('q'), function ($q) use ($request) {
                $term = '%' . trim($request->q) . '%';
                $q->where(function ($w) use ($term) {
                    $w->where('name', 'like', $term)
                      ->orWhere('name_en', 'like', $term)
                      ->orWhere('city', 'like', $term)
                      ->orWhere('description', 'like', $term)
                      ->orWhereHas('courses', fn ($c) => $c->where('title', 'like', $term));
                });
            })
            ->when($request->filled('country'), fn ($q) => $q->where('country', $request->country))
            ->when($request->filled('city'), fn ($q) => $q->where('city', $request->city))
            ->when($request->filled('category'), fn ($q) =>
                $q->whereHas('courses', fn ($c) => $this->published($c)->where('category', $request->category)))
            ->when($request->filled('mode'), fn ($q) =>
                $q->whereHas('courses', fn ($c) => $this->published($c)->where('delivery_mode', $request->mode)))
            ->when($request->type === 'workshop', fn ($q) =>
                $q->whereHas('courses', fn ($c) => $this->onlyWorkshops($this->published($c))))
            ->when($request->type === 'course', fn ($q) =>
                $q->whereHas('courses', fn ($c) => $this->onlyCourses($this->published($c))))
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $active = Center::where('status', 'active');

        $stats = [
            'centers'  => (clone $active)->count(),
            'courses'  => $this->published(CenterCourse::query())->count(),
            'students' => CenterStudent::count(),
            'rating'   => $hasRating ? round(CenterReview::avg('rating') ?? 0, 1) : 0,
        ];

        $countries  = (clone $active)->whereNotNull('country')->distinct()->orderBy('country')->pluck('country');
        $cities     = (clone $active)->whereNotNull('city')->distinct()->orderBy('city')->pluck('city');
        $categories = $this->published(CenterCourse::query())->whereNotNull('category')
                        ->distinct()->orderBy('category')->pluck('category');

        return view('centers-general.index', compact('centers', 'stats', 'countries', 'cities', 'categories'));
    }

     public function details(Center $center)
    {
        abort_unless($center->status === 'active', 404);

        $center->loadCount(['students as students_count']);
        if (Schema::hasColumn('center_reviews', 'rating')) {
            $center->loadAvg('reviews as rating', 'rating');
        }

        // 1) الدورات المنشورة التابعة للمركز
        $courses = $center->courses()
            ->whereIn('status', ['published', 'active'])
            ->orderByRaw('starts_at asc nulls last')
            ->get();

        // 2) الورشات المنشورة التابعة للمركز من جدول workshops مباشرة
        $workshops = DB::table('workshops')
            ->where('center_id', $center->id)
            ->where('status', 'published')
            ->orderByRaw('starts_at asc nulls last')
            ->get();

        $reviews = $center->reviews()->latest()->take(6)->get();

        // أسماء المدربين
        $instructors = User::whereIn('id', $courses->pluck('created_by')->filter()->unique())
                           ->pluck('name', 'id');

        return view('centers-general.details', compact('center', 'courses', 'workshops', 'reviews', 'instructors'));
    }

    /**
     * يجيب سجل الطالب في المركز (center_students) للمستخدم الحالي.
     * إذا $create = true وما كان موجود، بينشئه.
     */
    private function centerStudentFor(Center $center, $user, bool $create = false): ?CenterStudent
    {
        $cols = Schema::getColumnListing('center_students');
        $has  = fn ($c) => in_array($c, $cols);

        $student = null;
        if ($has('user_id') || $has('email')) {
            $student = CenterStudent::query()
                ->when($has('center_id'), fn ($q) => $q->where('center_id', $center->id))
                ->where(function ($q) use ($has, $user) {
                    if ($has('user_id')) $q->orWhere('user_id', $user->id);
                    if ($has('email'))   $q->orWhere('email', $user->email);
                })
                ->first();
        }

        if (! $student && $create) {
            $payload = [
                'center_id' => $center->id,
                'user_id'   => $user->id,
                'name'      => $user->name,
                'email'     => $user->email,
                'phone'     => $user->phone ?? null,
                'status'    => 'active',
                'source'    => 'website',
            ];
            $student = (new CenterStudent)->forceFill(array_intersect_key($payload, array_flip($cols)));
            $student->save();
        }

        return $student;
    }

    private function activeForm(CenterCourse $course): ?CenterCourseForm
    {
        return CenterCourseForm::where('center_course_id', $course->id)->where('is_active', true)->first();
    }

    private function assertPublicCourse(Center $center, CenterCourse $course): void
    {
        abort_unless($center->status === 'active', 404);
        abort_unless($course->center_id == $center->id && in_array($course->status, self::PUBLIC_STATUSES), 404);
    }

    /** يسجّل الطالب في center_enrollments (مرة وحدة) ويرجع الـ enrollment */
    private function enrollStudent(Center $center, CenterCourse $course, $user): CenterEnrollment
    {
        $student = $this->centerStudentFor($center, $user, create: true);

        $existing = CenterEnrollment::where('center_student_id', $student->id)
            ->where('center_course_id', $course->id)->first();
        if ($existing) return $existing;

        $cols    = Schema::getColumnListing('center_enrollments');
        $payload = [
            'center_student_id' => $student->id,
            'center_course_id'  => $course->id,
            'status'            => 'enrolled',
            'enrolled_at'       => now(),
        ];

        $enrollment = (new CenterEnrollment)->forceFill(array_intersect_key($payload, array_flip($cols)));
        $enrollment->save();
        return $enrollment;
    }

    /** يحول قيمة JSON (نص أو array) إلى array */
    private function jsonList($value): array
    {
        if (is_array($value)) return $value;
        if (is_string($value) && $value !== '') {
            $d = json_decode($value, true);
            return is_array($d) ? $d : [];
        }
        return [];
    }

    public function course(Center $center, CenterCourse $course)
    {
        $this->assertPublicCourse($center, $course);

        $instructor = $course->created_by ? User::find($course->created_by) : null;

        $student  = $this->centerStudentFor($center, auth()->user());
        $enrolled = $student
            ? CenterEnrollment::where('center_student_id', $student->id)
                ->where('center_course_id', $course->id)->exists()
            : false;

        $hasForm = (bool) $this->activeForm($course);

        // محتوى الدورة (من لوحة المركز)
        $outcomes = array_values(array_filter($this->jsonList($course->learning_outcomes)));
        $prereqs  = array_values(array_filter($this->jsonList($course->prerequisites)));
        $syllabus = array_values(array_filter($this->jsonList($course->syllabus), fn ($m) => ! empty($m['title'])));

        // التقييمات
        $rq          = CenterReview::where('center_course_id', $course->id)->where('status', 'published');
        $reviewCount = (clone $rq)->count();
        $avgRating   = $reviewCount ? round((clone $rq)->avg('rating'), 1) : 0;
        $dist        = (clone $rq)->selectRaw('rating, count(*) as c')->groupBy('rating')->pluck('c', 'rating');
        $reviews     = (clone $rq)->latest()->take(20)->get();
        $names       = User::whereIn('id', $reviews->pluck('user_id')->filter())->pluck('name', 'id');
        $reviewed    = CenterReview::where('center_course_id', $course->id)->where('user_id', auth()->id())->exists();
        $canReview   = $enrolled && ! $reviewed;

        return view('centers-general.course', compact(
            'center', 'course', 'instructor', 'enrolled', 'hasForm',
            'outcomes', 'prereqs', 'syllabus',
            'reviewCount', 'avgRating', 'dist', 'reviews', 'names', 'canReview'
        ));
    }

    public function storeReview(Request $request, Center $center, CenterCourse $course)
    {
        $this->assertPublicCourse($center, $course);

        $data = $request->validate([
            'rating'  => 'required|integer|between:1,5',
            'comment' => 'required|string|min:5|max:1500',
        ]);

        $user    = $request->user();
        $student = $this->centerStudentFor($center, $user);

        $enrolled = $student && CenterEnrollment::where('center_student_id', $student->id)
            ->where('center_course_id', $course->id)->exists();
        abort_unless($enrolled, 403, 'يمكن للمسجلين في الدورة فقط تقييمها.');

        $already = CenterReview::where('center_course_id', $course->id)->where('user_id', $user->id)->exists();
        if ($already) {
            return back()->withErrors(['comment' => 'لقد قمت بتقييم هذه الدورة مسبقاً.']);
        }

        $cols    = Schema::getColumnListing('center_reviews');
        $payload = [
            'center_id'        => $center->id,
            'center_course_id' => $course->id,
            'user_id'          => $user->id,
            'rating'           => $data['rating'],
            'comment'          => $data['comment'],
            'status'           => 'published',
            'reviewer_name'    => $user->name,
            'reviewer_email'   => $user->email,
        ];
        (new CenterReview)->forceFill(array_intersect_key($payload, array_flip($cols)))->save();

        return redirect()->to(route('centers.general.course', [$center, $course]) . '#reviewsSection')
            ->with('review_ok', 'شكراً لك! تم نشر تقييمك.');
    }

    /** صفحة فورم التسجيل اللي عمله المركز */
    public function registerForm(Center $center, CenterCourse $course)
    {
        $this->assertPublicCourse($center, $course);

        $form = $this->activeForm($course);
        if (! $form) {
            return redirect()->route('centers.general.course', [$center, $course]);
        }

        return view('centers-general.register', compact('center', 'course', 'form'));
    }

    public function submitForm(Request $request, Center $center, CenterCourse $course)
    {
        $this->assertPublicCourse($center, $course);

        $form = $this->activeForm($course);
        abort_unless($form, 404);

        $fields = $form->fields ?? [];
        $rules = []; $names = [];

        foreach ($fields as $f) {
            $k = 'answers.' . $f['key'];
            $r = [! empty($f['required']) ? 'required' : 'nullable'];
            $r = array_merge($r, match ($f['type']) {
                'email'  => ['email', 'max:150'],
                'number' => ['numeric'],
                'tel'    => ['string', 'max:30'],
                'select' => [Rule::in($f['options'] ?? [])],
                default  => ['string', 'max:2000'],
            });
            $rules[$k] = $r;
            $names[$k] = $f['label'];
        }

        $data = $request->validate($rules, [], $names);

        $answers = [];
        foreach ($fields as $f) {
            $answers[$f['key']] = ['label' => $f['label'], 'value' => $data['answers'][$f['key']] ?? null];
        }

        $enrollment = $this->enrollStudent($center, $course, $request->user());

        CenterFormSubmission::create([
            'center_id'            => $center->id,
            'center_course_id'     => $course->id,
            'user_id'              => $request->user()->id,
            'center_enrollment_id' => $enrollment->id,
            'answers'              => $answers,
        ]);

        return redirect()->route('centers.general.course', [$center, $course])->with('welcome', $course->title);
    }

    /** تسجيل مباشر: للدورات اللي المركز ما عمل لها فورم */
    public function enrollCourse(Request $request, Center $center, CenterCourse $course)
    {
        $this->assertPublicCourse($center, $course);
        $this->enrollStudent($center, $course, $request->user());

        return back()->with('welcome', $course->title);
    }

    /** استفسار عام من صفحة المركز (مش تسجيل في دورة) */
    public function enroll(Request $request, Center $center)
    {
        $data = $request->validate([
            'name'             => 'required|string|max:120',
            'email'            => 'required|email|max:150',
            'phone'            => 'required|string|max:30',
            'message'          => 'required|string|max:1000',
            'center_course_id' => 'nullable|exists:center_courses,id',
        ]);

        if (Schema::hasTable('center_inquiries')) {
            DB::table('center_inquiries')->insert($data + [
                'center_id'  => $center->id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            Log::info('Center inquiry', $data + ['center_id' => $center->id]);
        }

        return back()->with('success', 'تم إرسال استفسارك بنجاح، سيتواصل معك فريق المركز قريباً.');
    }
}
