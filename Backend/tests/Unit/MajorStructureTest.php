<?php

namespace Tests\Unit;

use App\Services\MajorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\File;
use Tests\TestCase;

class MajorStructureTest extends TestCase
{
    public function test_major_form_renders_faculty_only_when_university_has_faculties(): void
    {
        $source = File::get(resource_path('views/university/majors.blade.php'));
        $searchFrom = strpos($source, 'id="cdCascadeFields"');
        $start = strpos($source, '@if($universityHasColleges)', $searchFrom);
        $end = strpos($source, '@endif', $start);

        $this->assertNotFalse($searchFrom);
        $this->assertNotFalse($start);
        $this->assertNotFalse($end);

        $facultyField = substr($source, $start, $end + strlen('@endif') - $start);

        foreach ([true, false] as $universityHasColleges) {
            $html = Blade::render($facultyField, [
                'universityHasColleges' => $universityHasColleges,
            ]);

            $this->assertSame(
                $universityHasColleges,
                str_contains($html, 'id="cdCollegeField"')
            );
        }
    }

    public function test_major_service_accepts_a_deanship_without_a_faculty(): void
    {
        $service = new MajorService();

        $this->assertContains('nullable', $service->rules()['college_id']);

        $data = $service->mapRequestToMajorData(
            Request::create('/university/majors', 'POST'),
            [
                'name' => 'Test major',
                'deanship_id' => 1,
                'degree' => 'bachelor',
                'duration_years' => 4,
                'goals' => 'Test goals',
                'qualifications' => 'Test qualifications',
                'status' => 'published',
            ]
        );

        $this->assertNull($data['faculty_id']);
        $this->assertSame(1, $data['deanship_id']);
    }
}
