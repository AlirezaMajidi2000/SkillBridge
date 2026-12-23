<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InterviewRequest extends Model
{
    protected $fillable = [
        'company_user_id',
        'specialist_user_id',
        'scheduled_at',
        'company_message',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'company_user_id'
        );
    }

    public function specialist(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'specialist_user_id'
        );
    }
}
