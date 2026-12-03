<?php

namespace App\Repositories;

use App\Models\User;
use App\Models\UserAchievement;
use Illuminate\Support\Collection;

class AchievementRepository
{
    /**
     * Return all earned achievement keys for the user.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function forUser(User $user): Collection
    {
        return UserAchievement::query()
            ->where('user_id', $user->id)
            ->orderByDesc('earned_at')
            ->get()
            ->map(fn (UserAchievement $item) => [
                'achievementKey' => $item->achievement_key,
                'periodType' => $item->period_type,
                'periodKey' => $item->period_key,
                'xpAwarded' => $item->xp_awarded,
                'coinsAwarded' => $item->coins_awarded,
                'earnedAt' => $item->earned_at?->toIso8601String(),
            ]);
    }

    /**
     * Record an earned achievement for the user if not already earned for the period.
     */
    public function recordForUser(User $user, array $data): UserAchievement
    {
        return UserAchievement::query()->firstOrCreate(
            [
                'user_id' => $user->id,
                'achievement_key' => $data['achievementKey'],
                'period_key' => $data['periodKey'] ?? 'lifetime',
            ],
            [
                'period_type' => $data['periodType'] ?? 'lifetime',
                'xp_awarded' => $data['xpAwarded'] ?? 0,
                'coins_awarded' => $data['coinsAwarded'] ?? 0,
                'earned_at' => now(),
            ]
        );
    }
}
