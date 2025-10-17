<?php

namespace App\Services;

use App\Models\Booking;
use Illuminate\Support\Facades\Http;
use Exception;
use Illuminate\Support\Facades\Log;

class SmsService
{
    public function sendConfirmationNotification(Booking $booking): bool
    {
        $message = "Ваше бронирование подтверждено! {$booking->service->name} на {$booking->start_time->format('d.m.Y H:i')}. Тел: +7 999 123-45-67";

        return $this->sendSms($booking->phone, $message);
    }

    public function sendCancellationNotification(Booking $booking, string $reason = null): bool
    {
        $message = "Ваше бронирование отменено. " . ($reason ? "Причина: {$reason}" : "По техническим причинам");

        return $this->sendSms($booking->phone, $message);
    }

    public function sendReminderNotification(Booking $booking): bool
    {
        $message = "Напоминание: завтра в {$booking->start_time->format('H:i')} у вас {$booking->service->name}. Не опаздывайте!";

        return $this->sendSms($booking->phone, $message);
    }

    public function sendCustomNotification(Booking $booking, string $message): bool
    {
        $fullMessage = "Уведомление от Extreme Pro: {$message}";

        return $this->sendSms($booking->phone, $fullMessage);
    }

    private function sendSms(string $phone, string $message): bool
    {
        // Здесь интеграция с SMS-сервисом (SMS.ru, Twilio и т.д.)
        // Для демо просто логируем
        Log::info("SMS to {$phone}: {$message}");

        try {
            // Пример для SMS.ru
            /*
            $response = Http::post('https://sms.ru/sms/send', [
                'api_id' => config('services.smsru.api_id'),
                'to' => $phone,
                'msg' => $message,
                'json' => 1
            ]);

            return $response->successful();
            */

            return true; // Для демо всегда true
        } catch (Exception $e) {
            Log::error('SMS sending failed: ' . $e->getMessage());
            return false;
        }
    }
}
