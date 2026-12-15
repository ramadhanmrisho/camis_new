<?php

namespace App;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class Msdgapi
{
    public static function sendSMS($phone, string $message): array
    {
        return self::SMSAPI($message, $phone);
    }

    public static function SMSAPI(string $message, $phone): array
    {
        $apiKey = config('services.mgov_sms.api_key');
        $systemId = config('services.mgov_sms.system_id');
        if (!$apiKey || !$systemId) {
            Log::warning('mGov SMS credentials are missing.');

            return ['success' => false, 'statusCode' => 'configuration_error'];
        }

        $payload = json_encode([
            'recipients' => is_array($phone) ? implode(',', $phone) : $phone,
            'message' => $message,
            'datetime' => now('Africa/Dar_es_Salaam')->format('Y-m-d H:i:s'),
            'mobileServiceId' => config('services.mgov_sms.service_id'),
            'senderId' => config('services.mgov_sms.sender_id'),
            'messageId' => (string) Str::uuid(),
        ], JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);

        try {
            $response = Http::acceptJson()
                ->withHeaders([
                    'hash' => base64_encode(hash_hmac('sha256', $payload, $apiKey, true)),
                    'sysId' => $systemId,
                ])
                ->withOptions(['connect_timeout' => 5])
                ->timeout(30)
                ->withBody($payload, 'application/json')
                ->post(config('services.mgov_sms.url'));
        } catch (ConnectionException $exception) {
            Log::warning('Could not connect to the mGov SMS gateway.');

            return ['success' => false, 'statusCode' => 'connection_error'];
        }

        $result = [
            'success' => $response->successful() && $response->json('success') === true,
            'statusCode' => $response->json('statusCode') ?? $response->status(),
        ];

        if (!$result['success']) {
            Log::warning('The mGov SMS gateway did not accept the message.', [
                'http_status' => $response->status(),
                'gateway_status' => $result['statusCode'],
            ]);
        }

        return $result;
    }
}
