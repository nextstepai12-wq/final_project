<?php

namespace App\Http\Controllers;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class StudentChatbotController extends Controller
{
    public function send(Request $request)
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $baseUrl = rtrim((string) config('services.chat_service.base_url'), '/');
        $internalKey = (string) config('services.chat_service.internal_key');

        try {
            $response = Http::acceptJson()
                ->withHeaders(['X-Internal-Key' => $internalKey])
                ->timeout((int) config('services.chat_service.timeout', 90))
                ->post($baseUrl . '/chat', [
                    'user_id' => $request->user()->id,
                    'message' => $validated['message'],
                ]);
        } catch (ConnectionException $exception) {
            report($exception);

            return response()->json([
                'message' => 'خدمة الشات غير متاحة حاليًا.',
            ], 503);
        }

        if ($response->failed()) {
            return response()->json([
                'message' => 'تعذر الحصول على رد من المساعد حاليًا.',
            ], 502);
        }

        return response()->json($response->json(), $response->status());
    }
}
