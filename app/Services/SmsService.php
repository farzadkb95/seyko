<?php

namespace App\Services;

use App\Models\SmsLog;
use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * IPPanel Edge API — pattern ("dynamic") SMS.
 * POST {base}/api/send  { sending_type: "pattern", from_number, code, recipients: [one], params: {...} }
 * Credentials come from Admin › Settings (fallback: .env IPPANEL_*).
 */
class SmsService
{
    public function enabled(): bool
    {
        return (bool) setting('sms_enabled') && $this->apiKey() && $this->sender();
    }

    public function sendPattern(string $mobile, ?string $patternCode, array $params, string $event): bool
    {
        if (! $this->enabled() || ! $patternCode) {
            return false; // SMS off or this message type has no pattern yet
        }

        $log = SmsLog::create([
            'mobile' => $mobile, 'event' => $event, 'pattern' => $patternCode, 'status' => 'pending',
            // never store login codes in plain text
            'params' => $event === 'otp' ? ['code' => '•••••'] : $params,
        ]);

        try {
            $res = Http::withHeaders(['Authorization' => $this->apiKey()])
                ->acceptJson()->timeout(15)
                ->post(rtrim(config('ippanel.base_url'), '/').'/api/send', [
                    'sending_type' => 'pattern',
                    'from_number' => $this->sender(),
                    'code' => $patternCode,
                    'recipients' => [self::e164($mobile)],
                    'params' => array_map('strval', $params), // IPPanel expects string values
                ]);

            $ok = $res->successful() && $res->json('meta.status') === true;
            $log->update(['status' => $ok ? 'sent' : 'failed', 'response' => mb_substr($res->body(), 0, 1000)]);

            return $ok;
        } catch (Throwable $e) {
            $log->update(['status' => 'failed', 'response' => mb_substr($e->getMessage(), 0, 1000)]);

            return false;
        }
    }

    /** 09121234567 / ۰۹۱۲… / 9121234567 → +989121234567 */
    public static function e164(string $mobile): string
    {
        $digits = preg_replace('/\D/', '', (string) fa_to_en($mobile));
        if (str_starts_with($digits, '0')) {
            $digits = '98'.substr($digits, 1);
        } elseif (str_starts_with($digits, '9') && strlen($digits) === 10) {
            $digits = '98'.$digits;
        }

        return '+'.$digits;
    }

    private function apiKey(): ?string
    {
        return setting('sms_api_key') ?: config('ippanel.api_key');
    }

    private function sender(): ?string
    {
        $sender = setting('sms_sender') ?: config('ippanel.sender');

        return $sender ? self::e164($sender) : null;
    }
}
