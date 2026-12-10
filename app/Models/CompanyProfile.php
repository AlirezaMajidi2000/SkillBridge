<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CompanyProfile extends Model
{
    protected $table = 'company_profile';

    protected $fillable = [
        'user_id',
        'company_name',
        'national_id',
        'registration_number',
        'establishment_year',
        'province_id',
        'city_id',
        'ceo_name',
        'contact_mobile',
        'company_email',
        'website_url',
        'logo_file_id',
        'innovation_status',
        'innovation_proof',
        'main_domain',
        'secondary_domains',
        'company_summary',
        'development_stage',
        'offerings',
        'technical_team_size',
        'key_capabilities',
        'key_achievements',
        'collaborations',
        'certificate_files',
        'specialist_needs',
        'no_current_need',
        'need_description',
        'brochure_file_id',
        'image_file_ids',
        'profile_consent',
        'is_completed',
    ];

    protected function casts(): array
    {
        return [
            'secondary_domains' => 'array',
            'offerings' => 'array',
            'certificate_files' => 'array',
            'specialist_needs' => 'array',
            'image_file_ids' => 'array',
            'establishment_year' => 'integer',
            'technical_team_size' => 'integer',
            'no_current_need' => 'boolean',
            'profile_consent' => 'boolean',
            'is_completed' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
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
