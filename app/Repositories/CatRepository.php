<?php

namespace App\Repositories;

use App\Models\Cat;
use App\Models\User;
use Illuminate\Support\Collection;

class CatRepository
{
    /**
     * Return all unlocked cats uploaded by the given user.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function forUser(User $user): Collection
    {
        return Cat::query()
            ->where('user_id', $user->id)
            ->orderByDesc('captured_at')
            ->orderByDesc('id')
            ->get()
            ->map(fn (Cat $cat) => $cat->toFrontendArray());
    }

    /**
     * Persist a newly uploaded cat for the given user.
     */
    public function createForUser(User $user, array $data): Cat
    {
        return Cat::query()->create([
            'user_id' => $user->id,
            'client_id' => $data['id'] ?? null,
            'name' => $data['name'],
            'pattern' => $data['pattern'],
            'color' => $data['color'],
            'area' => $data['area'] ?? '',
            'image' => $data['image'],
            'fat' => $data['fat'] ?? 3,
            'gangster' => $data['gangster'] ?? 3,
            'rating_scale' => $data['ratingScale'] ?? 5,
            'note' => $data['note'] ?? '',
            'moment' => $data['moment'] ?? '',
            'place_type' => $data['placeType'] ?? '',
            'place_moniker' => $data['placeMoniker'] ?? '',
            'new_face' => $data['newFace'] ?? true,
            'captured_at' => $data['capturedAt'] ?? now(),
            'location_source' => $data['locationSource'] ?? 'gps',
            'location_accuracy' => $data['locationAccuracy'] ?? null,
            'time_label' => $data['time'] ?? 'just now',
            'lat' => $data['lat'] ?? null,
            'lng' => $data['lng'] ?? null,
            'is_public' => (bool) ($data['isPublic'] ?? false),
        ]);
    }

    /**
     * Return public cat pins from all users within a 50km radius.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function publicWithinRadius(float $lat, float $lng, float $radiusKm = 50.0): Collection
    {
        return Cat::query()
            ->where('is_public', true)
            ->whereNotNull('lat')
            ->whereNotNull('lng')
            ->get()
            ->filter(function (Cat $cat) use ($lat, $lng, $radiusKm) {
                $earthRadius = 6371.0;
                $dLat = deg2rad((float) $cat->lat - $lat);
                $dLng = deg2rad((float) $cat->lng - $lng);
                $a = sin($dLat / 2) ** 2
                    + cos(deg2rad($lat)) * cos(deg2rad((float) $cat->lat)) * sin($dLng / 2) ** 2;
                $distance = 2 * $earthRadius * asin(min(1.0, sqrt($a)));
                return $distance <= $radiusKm;
            })
            ->map(fn (Cat $cat) => $cat->toFrontendArray())
            ->values();
    }
}
