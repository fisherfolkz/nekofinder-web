<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAchievement extends Model
{
    protected $fillable = [
        'user_id',
        'achievement_key',
        'period_type',
        'period_key',
        'xp_awarded',
        'coins_awarded',
        'earned_at',
    ];

    protected function casts(): array
    {
        return [
            'xp_awarded' => 'integer',
            'coins_awarded' => 'integer',
            'earned_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
