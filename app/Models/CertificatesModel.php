<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CertificatesModel extends Model

{
    protected $table = 'certificates';

    protected $fillable = [
        'name',
        'holder_name', 
        'organizer_name',
        'credential_id',
        'issued_at',
        'expired_at',
        'file_path',
        'is_pinned',
    ];

    protected $casts = [
        'issued_at'  => 'date',
        'expired_at' => 'date',
        'is_pinned'  => 'boolean',
    ];

    public function isExpired(): bool
    {
        if (! $this->expired_at) {
            return false;
        }

        // Treat expiration as end of the day so a certificate with today's date
        // remains valid until the day's end.
        $expires = $this->expired_at->copy()->endOfDay();

        return $expires->isPast();
    }

    public function isExpiringSoon(): bool
    {
        if (! $this->expired_at) {
            return false;
        }

        $expires = $this->expired_at->copy()->endOfDay();

        // Not considered "expiring soon" if already expired.
        if ($expires->isPast()) {
            return false;
        }

        // Expiring soon if the expiration is within 2 months from now (inclusive).
        return $expires->lessThanOrEqualTo(now()->copy()->addMonths(2)->endOfDay());
    }

    public function isValid(): bool
    {
        return ! $this->isExpired() && ! $this->isExpiringSoon();
    }
}

