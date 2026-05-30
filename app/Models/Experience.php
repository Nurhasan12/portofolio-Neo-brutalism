<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    protected $table = 'experience';

    protected $fillable = [
        'company_name',
        'position',
        'status',
        'start_date',
        'end_date',
        'description',
        'technologies',
        'certificate_path',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'description' => 'array',
        'technologies' => 'array',
    ];
}
