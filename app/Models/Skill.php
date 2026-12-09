<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $table = 'skills';

    protected $fillable = [
        'name',
        'category',
        'logo',
    ];

    /**
     * Generate a compact 1-2 character monogram for skills without an uploaded logo.
     */
    public function monogram(): string
    {
        return self::monogramFor((string) $this->name);
    }

    /**
     * Compute a compact 1-2 character monogram from a skill name.
     */
    public static function monogramFor(string $name): string
    {
        $parts = preg_split('/[\s\/\.\-_]+/', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        if (count($parts) >= 2) {
            return mb_strtoupper(mb_substr($parts[0], 0, 1).mb_substr($parts[1], 0, 1));
        }

        return mb_strtoupper(mb_substr($parts[0] ?? 'SK', 0, 2));
    }
}
