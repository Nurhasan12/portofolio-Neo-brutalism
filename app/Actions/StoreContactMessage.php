<?php

namespace App\Actions;

use App\Models\ContactMessage;
use App\Notifications\ContactMessageReceived;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Notification;

class StoreContactMessage
{
    public function handle(array $data, ?string $ipAddress = null, ?string $userAgent = null): ContactMessage
    {
        $contactValue = trim((string) $data['contact']);
        $contactType = filter_var($contactValue, FILTER_VALIDATE_EMAIL) ? 'email' : 'whatsapp';

        if ($contactType === 'whatsapp') {
            $contactValue = preg_replace('/\D+/', '', $contactValue);

            if (str_starts_with($contactValue, '0')) {
                $contactValue = '62' . substr($contactValue, 1);
            } elseif (str_starts_with($contactValue, '8')) {
                $contactValue = '62' . $contactValue;
            }
        } else {
            $contactValue = strtolower($contactValue);
        }

        $contactMessage = ContactMessage::create([
            'name' => $data['name'],
            'email' => $contactValue,
            'contact_type' => $contactType,
            'subject' => $data['subject'] ?? null,
            'message' => $data['message'],
            'ip_address' => $ipAddress,
            'user_agent' => $userAgent ? substr($userAgent, 0, 1000) : null,
        ]);

        $inboxEmail = config('services.contact.inbox_email');

        if ($inboxEmail) {
            Notification::route('mail', $inboxEmail)
                ->notify(new ContactMessageReceived($contactMessage));
        }

        $whatsappWebhookUrl = config('services.contact.whatsapp_webhook_url');

        if ($whatsappWebhookUrl) {
            try {
                Http::timeout(10)
                    ->acceptJson()
                    ->withToken(config('services.contact.whatsapp_webhook_token'))
                    ->post($whatsappWebhookUrl, [
                        'to' => config('services.contact.whatsapp_target'),
                        'name' => $contactMessage->name,
                        'contact_type' => $contactMessage->contact_type,
                        'contact' => $contactMessage->email,
                        'subject' => $contactMessage->subject,
                        'message' => $contactMessage->message,
                    ]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return $contactMessage;
    }
}