<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MacReviewSummaries
{
    public function get(?string $reviewNumber): ?array
    {
        if (!$reviewNumber) {
            return [];
        }

        try {
            $response = Http::acceptJson()
                ->withOptions(['connect_timeout' => 3])
                ->timeout(10)
                ->post(rtrim(config('services.mac.url'), '/') . '/review_summaries', [
                    'review_no' => $reviewNumber,
                ]);
        } catch (ConnectionException $exception) {
            Log::warning('Could not connect to Mac review summaries.');
            return null;
        }

        $status = $response->json('statusCode');
        $summary = $response->json('message');
        if ($status === 404) {
            return [];
        }
        if ($response->successful() && $status === 200 && is_array($summary)) {
            return $summary;
        }

        Log::warning('Unexpected Mac review summary response.', [
            'http_status' => $response->status(),
            'api_status' => $status,
        ]);

        return null;
    }
}
