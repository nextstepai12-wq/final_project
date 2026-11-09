<?php

namespace Tests\Feature\Center;

use App\Models\Center;
use App\Models\CenterCourse;
use App\Models\CenterStudent;
use App\Models\User;
use App\Services\CenterMetricsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

/** اختبارات تحديث مؤشرات المركز وإبطال الكاش تلقائياً. */
class MetricsCacheTest extends TestCase
{
    use RefreshDatabase;

    /** يتأكد أن إنشاء مورد يغير الإحصاء المخزن مؤقتاً. */
    public function test_metrics_cache_is_invalidated_after_create(): void
    {
        Cache::flush();
        $center = Center::factory()->create();
        $service = app(CenterMetricsService::class);
        $this->assertSame(0, $service->sidebarCounts($center->id)['courses']);

        CenterCourse::factory()->create(['center_id' => $center->id]);

        $this->assertSame(1, $service->sidebarCounts($center->id)['courses']);
    }

    /** يتأكد أن تحديث وحذف مورد يبطلان إحصاءات المركز. */
    public function test_metrics_cache_is_invalidated_after_update_and_delete(): void
    {
        Cache::flush();
        $center = Center::factory()->create();
        $student = CenterStudent::factory()->create(['center_id' => $center->id]);
        $service = app(CenterMetricsService::class);
        $this->assertSame(1, $service->sidebarCounts($center->id)['students']);

        $student->update(['status' => 'completed']);
        $student->delete();

        $this->assertSame(0, $service->sidebarCounts($center->id)['students']);
    }
}
