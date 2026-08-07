<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'name', 'category', 'description', 'target_funding', 'gathered_funding',
        'roi', 'duration_months', 'risk_level', 'status', 'thumbnail', 'cover',
        'logo', 'gallery'
    ];

    protected $casts = [
        'gallery' => 'array'
    ];

    public function investments()
    {
        return $this->hasMany(Investment::class);
    }
}
