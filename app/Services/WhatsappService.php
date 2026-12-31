<?php

namespace App\Services;

use App\Models\WhatsappSetting;
use App\Models\WhatsappLog;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappService
{
    protected WhatsappSetting $settings;
    protected int $schoolId;

    public function __construct(int $schoolId)
    {
        $this->schoolId = $schoolId;
        $this->settings = WhatsappSetting::forSchool($schoolId);
    }

    /**
     * Check if Meta API is available for this school
     */
    public function hasApi(): bool
    {
        return $this->settings->hasApi();
    }

    /**
     * Send message via Meta Cloud API
     */
    public function sendTemplate(string $phone, string $templateName, array $parameters = [], string $type = 'general', string $recipientName = ''): bool
    {
        if (! $this->hasApi()) {
            return false;
        }

        $phone = $this->formatPhone($phone);
        if (! $phone) return false;

        $components = [];
        if ($parameters) {
            $params = array_map(fn($v) => ['type' => 'text', 'text' => (string) $v], array_values($parameters));
            $components[] = ['type' => 'body', 'parameters' => $params];
        }

        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $phone,
            'type' => 'template',
            'template' => [
                'name' => $templateName,
                'language' => ['code' => 'en'],
                'components' => $components,
            ],
        ];

        try {
            $response = Http::withToken($this->settings->access_token)
                ->post("https://graph.facebook.com/v21.0/{$this->settings->phone_number_id}/messages", $payload);

            $success = $response->successful();
            $waMessageId = $response->json('messages.0.id');

            WhatsappLog::create([
                'school_id' => $this->schoolId,
                'type' => $type,
                'recipient_phone' => $phone,
                'recipient_name' => $recipientName,
                'method' => 'api',
                'status' => $success ? 'sent' : 'failed',
                'wa_message_id' => $waMessageId,
                'message_body' => json_encode(['template' => $templateName, 'params' => $parameters]),
            ]);

            if (! $success) {
                Log::error('WhatsApp API error', ['school' => $this->schoolId, 'response' => $response->json()]);
            }

            return $success;
        } catch (\Exception $e) {
            Log::error('WhatsApp API exception', ['school' => $this->schoolId, 'error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Send a plain text message via Meta Cloud API
     */
    public function sendText(string $phone, string $message, string $type = 'general', string $recipientName = ''): bool
    {
        if (! $this->hasApi()) {
            return false;
        }

        $phone = $this->formatPhone($phone);
        if (! $phone) return false;

        $payload = [
            'messaging_product' => 'whatsapp',
            'to' => $phone,
            'type' => 'text',
            'text' => ['body' => $message],
        ];

        try {
            $response = Http::withToken($this->settings->access_token)
                ->post("https://graph.facebook.com/v21.0/{$this->settings->phone_number_id}/messages", $payload);

            $success = $response->successful();

            WhatsappLog::create([
                'school_id' => $this->schoolId,
                'type' => $type,
                'recipient_phone' => $phone,
                'recipient_name' => $recipientName,
                'method' => 'api',
                'status' => $success ? 'sent' : 'failed',
                'wa_message_id' => $response->json('messages.0.id'),
                'message_body' => $message,
            ]);

            return $success;
        } catch (\Exception $e) {
            Log::error('WhatsApp API exception', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Generate wa.me link (fallback when no API)
     */
    public static function wameLink(string $phone, string $message): string
    {
        $phone = self::staticFormatPhone($phone);
        if (! $phone) return '#';
        $message = urlencode($message);
        return "https://wa.me/{$phone}?text={$message}";
    }

    /**
     * Generate fee reminder message text
     */
    public static function feeReminderMessage(string $schoolName, string $studentName, string $class, string $amount, string $dueDate): string
    {
        return "Dear Parent,\n\n"
            . "This is a reminder from *{$schoolName}*.\n\n"
            . "Student: *{$studentName}*\n"
            . "Class: *{$class}*\n"
            . "Fee Amount: *₹{$amount}*\n"
            . "Due Date: *{$dueDate}*\n\n"
            . "Please pay the fee before the due date to avoid late charges.\n\n"
            . "Thank you.";
    }

    /**
     * Generate attendance alert message
     */
    public static function attendanceMessage(string $schoolName, string $studentName, string $class, string $date): string
    {
        return "Dear Parent,\n\n"
            . "This is to inform you that *{$studentName}* (Class *{$class}*) was marked *absent* today ({$date}) at *{$schoolName}*.\n\n"
            . "If this is incorrect, please contact the school.\n\n"
            . "Thank you.";
    }

    /**
     * Generate notice message
     */
    public static function noticeMessage(string $schoolName, string $title, string $content): string
    {
        $content = strip_tags($content);
        if (strlen($content) > 500) $content = substr($content, 0, 500) . '...';

        return "*{$schoolName} — Notice*\n\n"
            . "*{$title}*\n\n"
            . "{$content}";
    }

    /**
     * Generate result message
     */
    public static function resultMessage(string $schoolName, string $studentName, string $exam, string $class, ?string $link = null): string
    {
        $msg = "Dear Parent,\n\n"
            . "Results for *{$exam}* have been published for *{$studentName}* (Class *{$class}*) at *{$schoolName}*.";
        if ($link) $msg .= "\n\nView marksheet: {$link}";
        $msg .= "\n\nThank you.";
        return $msg;
    }

    /**
     * Format phone to international format (India default)
     */
    protected function formatPhone(string $phone): ?string
    {
        return self::staticFormatPhone($phone);
    }

    public static function staticFormatPhone(string $phone): ?string
    {
        $phone = preg_replace('/[^0-9]/', '', $phone);
        if (! $phone || strlen($phone) < 10) return null;

        // If 10 digits, assume India (+91)
        if (strlen($phone) === 10) {
            $phone = '91' . $phone;
        }
        // If starts with 0, remove it and add 91
        if (str_starts_with($phone, '0')) {
            $phone = '91' . substr($phone, 1);
        }

        return $phone;
    }
}
