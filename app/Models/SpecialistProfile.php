<?php

namespace App\Models;

use App\Models\Province;
use App\Models\City;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SpecialistProfile extends Model
{
    protected $table = 'specialist_profile';

    protected $fillable = [
        'user_id',
        'province_id',
        'city_id',
        'organization',
        'job_title',
        'employment_status',
        'degree',
        'field_of_study',
        'university',
        'main_specialty',
        'industry_experience',
        'work_experience',
        'skills_summary',
        'cv_file_id',
        'collaboration_services',
        'work_modes',
        'availability',
        'weekly_hours',
        'additional_info',
        'profile_consent',
        'is_completed',
    ];

    protected function casts(): array
    {
        return [
            'industry_experience' => 'array',
            'work_experience' => 'array',
            'collaboration_services' => 'array',
            'profile_consent' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class, 'province_id');
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class, 'city_id');
    }
}
