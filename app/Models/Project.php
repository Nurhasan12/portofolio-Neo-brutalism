<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'title',
        'sector',
        'brief',
        'tech_stack',
        'deployment_date',
        'status',
        'asset',
        'documentation',
    ];

    protected $casts = [
        'tech_stack' => 'array',
    ];
}
