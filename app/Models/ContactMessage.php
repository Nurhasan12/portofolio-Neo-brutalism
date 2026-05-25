<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\UseFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'name',
    'email',
    'contact_type',
    'subject',
    'message',
    'is_read',
    'read_at',
    'ip_address',
    'user_agent',
])]
class ContactMessage extends Model
{
    /** @use HasFactory<\Database\Factories\ContactMessageFactory> */
    use HasFactory;

    protected $casts = [
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function isWhatsAppContact(): bool
    {
        return $this->contact_type === 'whatsapp';
    }

    public function replyUrl(): string
    {
        return $this->isWhatsAppContact()
            ? 'https://wa.me/' . $this->whatsappNumber()
            : 'mailto:' . $this->email;
    }

    public function replyLabel(): string
    {
        return $this->isWhatsAppContact() ? 'Reply WA' : 'Reply Email';
    }

    public function contactLabel(): string
    {
        return $this->isWhatsAppContact() ? 'WhatsApp' : 'Email';
    }

    public function whatsappNumber(): string
    {
        $number = preg_replace('/\D+/', '', (string) $this->email);

        if (str_starts_with($number, '0')) {
            $number = '62' . substr($number, 1);
        } elseif (str_starts_with($number, '8')) {
            $number = '62' . $number;
        }

        return $number;
    }
}