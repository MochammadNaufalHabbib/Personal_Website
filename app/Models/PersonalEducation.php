<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PersonalEducation extends Model
{
    use HasFactory;

    protected $fillable = [
        'institution',
        'degree',
        'major',
        'start_year',
        'end_year',
        'is_current',
        'order',
    ];

    protected $casts = [
        'start_year' => 'integer',
        'end_year' => 'integer',
        'is_current' => 'boolean',
        'order' => 'integer',
    ];
}
