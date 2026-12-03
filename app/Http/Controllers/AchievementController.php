<?php

namespace App\Http\Controllers;

use App\Repositories\AchievementRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AchievementController extends Controller
{
    public function __construct(private readonly AchievementRepository $achievements)
    {
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'achievements' => $this->achievements->forUser($request->user())->values(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'achievementKey' => ['required', 'string', 'max:120'],
            'periodType' => ['nullable', 'string', 'max:32'],
            'periodKey' => ['nullable', 'string', 'max:64'],
            'xpAwarded' => ['nullable', 'integer', 'min:0'],
            'coinsAwarded' => ['nullable', 'integer', 'min:0'],
        ]);

        $achievement = $this->achievements->recordForUser($request->user(), $validated);

        return response()->json([
            'achievement' => [
                'achievementKey' => $achievement->achievement_key,
                'periodType' => $achievement->period_type,
                'periodKey' => $achievement->period_key,
                'xpAwarded' => $achievement->xp_awarded,
                'coinsAwarded' => $achievement->coins_awarded,
                'earnedAt' => $achievement->earned_at?->toIso8601String(),
            ],
        ], 201);
    }
}
