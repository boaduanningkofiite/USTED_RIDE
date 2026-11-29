<?php
declare(strict_types=1);

/**
 * Optional Twilio adapter.
 * Credentials must be provided through environment variables, never committed to source control.
 */
final class SmsService {
    public function sendBookingConfirmation(string $to, string $message): array {
        $sid = getenv('TWILIO_ACCOUNT_SID');
        $token = getenv('TWILIO_AUTH_TOKEN');
        $from = getenv('TWILIO_FROM_NUMBER');

        if (!$sid || !$token || !$from) {
            return ['sent' => false, 'status' => 'not_configured',
                'message' => 'SMS credentials are not configured; in-app confirmation was used.'];
        }

        if (!function_exists('curl_init')) {
            return ['sent' => false, 'status' => 'curl_missing',
                'message' => 'PHP cURL extension is required for SMS.'];
        }

        $url = "https://api.twilio.com/2010-04-01/Accounts/{$sid}/Messages.json";
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST => true,
            CURLOPT_POSTFIELDS => http_build_query(['To'=>$to, 'From'=>$from, 'Body'=>$message]),
            CURLOPT_USERPWD => "{$sid}:{$token}",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 15,
        ]);
        $response = curl_exec($ch);
        $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return ['sent' => $status >= 200 && $status < 300, 'status' => $status,
            'message' => $status >= 200 && $status < 300 ? 'SMS accepted by provider.' : 'SMS provider request failed.',
            'response' => $response];
    }
}
