<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\University;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Schema;

class UniversityController extends Controller
{
    /**
     * الأعمدة الاختيارية في جدول الجامعات
     */
    protected static function optionalUniversityColumns(): array
    {
        $optionalColumns = [
            'sector',
            'ranking',
            'type',
        ];

        return array_values(
            array_filter(
                $optionalColumns,
                fn ($column) => Schema::hasColumn('universities', $column)
            )
        );
    }

    /**
     * جميع الجامعات
     */
    public function index(): JsonResponse
    {
        $baseColumns = [
            'id',
            'name',
            'cover_image',
            'logo',
            'location',
            'description',
        ];

        $columns = array_merge(
            $baseColumns,
            self::optionalUniversityColumns()
        );

        $universities = University::select($columns)
            ->withCount([
                'faculties',
                'deanships',
                'majors',
                'studentProfiles as students_count',
            ])
            ->get();

        foreach ($universities as $university) {

            if (!isset($university->sector)) {
                $university->sector = null;
            }

            if (!isset($university->students_count)) {
                $university->students_count = null;
            }

            if (!isset($university->ranking)) {
                $university->ranking = null;
            }
        }

        return response()->json([
            'status' => 'success',
            'data' => $universities,
        ]);
    }

    /**
     * تفاصيل جامعة واحدة
     *
     * الهيكل:
     *
     * الجامعة
     *   ├── الكليات
     *   │     └── العمادات
     *   │           └── التخصصات
     *   │
     *   └── العمادات العامة
     *         └── التخصصات
     */
    public function show($id): JsonResponse
    {
        $university = University::with([
            /*
             * كل كلية
             */
            'faculties',

            /*
             * العمادات التابعة لكل كلية
             */
            'deanships',

            /*
             * التخصصات التابعة لكل كلية
             */
            'faculties.majors',

            /*
             * التخصصات التابعة لكل عمادة
             */
            'deanships.majors',

        ])->find($id);

        if (!$university) {
            return response()->json([
                'status' => 'error',
                'message' => 'الجامعة غير موجودة',
            ], 404);
        }

        /*
         * الكليات
         */
        $university->faculties =
            $university->faculties->map(function ($faculty) use ($university) {

                /*
                 * العمادات التابعة لهذه الكلية
                 */
                $faculty->deanships =
                    $university->deanships
                        ->where('faculty_id', $faculty->id)
                        ->values();

                return $faculty;
            });

        /*
         * العمادات العامة:
         * faculty_id = null
         */
        $university->general_deanships =
            $university->deanships
                ->whereNull('faculty_id')
                ->values();

        /*
         * إحصائيات
         */
        $university->faculties_count =
            $university->faculties->count();

        $university->deanships_count =
            $university->deanships->count();

        /*
         * عدد التخصصات بدون تكرار
         */
        $majorIds = collect();

        foreach ($university->faculties as $faculty) {

            $majorIds = $majorIds->merge(
                $faculty->majors->pluck('id')
            );

            foreach ($faculty->deanships as $deanship) {

                $majorIds = $majorIds->merge(
                    $deanship->majors->pluck('id')
                );
            }
        }

        foreach ($university->general_deanships as $deanship) {

            $majorIds = $majorIds->merge(
                $deanship->majors->pluck('id')
            );
        }

        $university->majors_count =
            $majorIds->unique()->count();

        /*
         * الأعمدة الاختيارية
         */
        if (!isset($university->sector)) {
            $university->sector = null;
        }

        if (!isset($university->students_count)) {
            $university->students_count = null;
        }

        if (!isset($university->ranking)) {
            $university->ranking = null;
        }

        return response()->json([
            'status' => 'success',
            'data' => $university,
        ]);
    }
}
