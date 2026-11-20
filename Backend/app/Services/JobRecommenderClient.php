<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class JobRecommenderClient
{
    private function http()
    {
        return Http::withHeaders(['X-API-Key' => config('services.job_recommender.key')])
            ->baseUrl(config('services.job_recommender.url'));
    }

    public function forStudent(int $studentId): array
    {
        return Cache::remember("job-rec:{$studentId}", 600, function () use ($studentId) {
            try {
                $res = $this->http()->timeout(15)->get("/students/{$studentId}/recommendations");
                return $res->successful() ? $res->json() : [];
            } catch (\Throwable $e) {
                Log::warning('Job recommender failed', ['error' => $e->getMessage()]);
                return [];
            }
        });
    }

    // يُستدعى عند تحديث الملف الشخصي (يفضّل داخل Job في الـ queue لأنه بطيء)
    public function refresh(int $studentId): void
    {
        try {
            $this->http()->timeout(60)->post("/students/{$studentId}/embed");
            $this->http()->timeout(60)->post("/students/{$studentId}/match", (object) []);
            Cache::forget("job-rec:{$studentId}");
        } catch (\Throwable $e) {
            Log::warning('Job recommender refresh failed', ['error' => $e->getMessage()]);
        }
    }
}
