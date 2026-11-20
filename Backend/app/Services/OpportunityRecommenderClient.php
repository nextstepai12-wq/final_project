<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class OpportunityRecommenderClient
{
    private function http()
    {
        return Http::withHeaders([
            'X-API-Key' => config('services.opportunity_recommender.key')
        ])->baseUrl(config('services.opportunity_recommender.url'));
    }

    /**
     * جلب توصيات الكورسات والورشات للطالب
     */
    public function forStudent(int $studentId, int $limit = 20): array
    {
        $cacheKey = "opp-rec:{$studentId}";

        // إذا كانت التوصيات مخزنة مسبقاً وتتضمن نتائج، نرجعها مباشرة
        if (Cache::has($cacheKey)) {
            $cached = Cache::get($cacheKey);
            if (!empty($cached['recommendations'])) {
                return $cached;
            }
            Cache::forget($cacheKey);
        }

        try {
            // مهلة 60 ثانية للانتهاء من معالجة الذكاء الاصطناعي
            $response = $this->http()->timeout(60)->post('/v1/recommendations', [
                'user_id' => $studentId,
                'options' => [
                    'limit'   => $limit,
                    'types'   => ['course', 'workshop'],
                    'explain' => false,
                    'lang'    => 'ar'
                ]
            ]);

            if ($response->successful()) {
                $data = $response->json();
                // نخزن في الكاش فقط إذا كانت هناك توصيات ناجحة
                if (!empty($data['recommendations'])) {
                    Cache::put($cacheKey, $data, 600);
                }
                return $data;
            }

            Log::warning('OpportunityRecommender error: ' . $response->status() . ' - ' . $response->body());
            return [];
        } catch (\Throwable $e) {
            Log::warning('OpportunityRecommender failed: ' . $e->getMessage());
            return [];
        }
    }

    public function clearCache(int $studentId): void
    {
        Cache::forget("opp-rec:{$studentId}");
    }
}
