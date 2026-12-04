<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cat extends Model
{
    protected $fillable = [
        'user_id',
        'client_id',
        'name',
        'pattern',
        'color',
        'area',
        'image',
        'fat',
        'gangster',
        'rating_scale',
        'note',
        'moment',
        'place_type',
        'place_moniker',
        'new_face',
        'captured_at',
        'location_source',
        'location_accuracy',
        'time_label',
        'lat',
        'lng',
        'is_public',
    ];

    protected function casts(): array
    {
        return [
            'fat' => 'float',
            'gangster' => 'float',
            'rating_scale' => 'integer',
            'new_face' => 'boolean',
            'captured_at' => 'datetime',
            'location_accuracy' => 'float',
            'lat' => 'float',
            'lng' => 'float',
            'is_public' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function toFrontendArray(): array
    {
        return [
            'id' => $this->client_id ?: (string) $this->id,
            'dbId' => $this->id,
            'name' => $this->name,
            'pattern' => $this->pattern,
            'color' => $this->color,
            'area' => $this->area ?? '',
            'image' => $this->image,
            'fat' => $this->fat,
            'gangster' => $this->gangster,
            'ratingScale' => $this->rating_scale,
            'note' => $this->note ?? '',
            'moment' => $this->moment ?? '',
            'placeType' => $this->place_type ?? '',
            'placeMoniker' => $this->place_moniker ?? '',
            'newFace' => $this->new_face,
            'capturedAt' => $this->captured_at?->toIso8601String() ?? $this->created_at?->toIso8601String(),
            'locationSource' => $this->location_source ?? 'gps',
            'locationAccuracy' => $this->location_accuracy,
            'time' => $this->time_label ?? 'just now',
            'lat' => $this->lat,
            'lng' => $this->lng,
            'seeded' => false,
        ];
    }
}
