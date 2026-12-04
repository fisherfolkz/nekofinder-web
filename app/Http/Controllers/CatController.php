<?php

namespace App\Http\Controllers;

use App\Repositories\CatRepository;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatController extends Controller
{
    public function __construct(private readonly CatRepository $cats)
    {
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json([
            'cats' => $this->cats->forUser($request->user())->values(),
        ]);
    }

    public function mapPins(Request $request): JsonResponse
    {
        $lat = (float) $request->query('lat', 8.9475);
        $lng = (float) $request->query('lng', 125.5406);

        return response()->json([
            'pins' => $this->cats->publicWithinRadius($lat, $lng, 50.0),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'id' => ['nullable', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:120'],
            'pattern' => ['required', 'string', 'max:80'],
            'color' => ['required', 'string', 'max:80'],
            'area' => ['nullable', 'string', 'max:160'],
            'image' => ['required', 'string'],
            'fat' => ['nullable', 'numeric', 'min:1', 'max:5'],
            'gangster' => ['nullable', 'numeric', 'min:1', 'max:5'],
            'ratingScale' => ['nullable', 'integer', 'min:1', 'max:10'],
            'note' => ['nullable', 'string', 'max:1000'],
            'moment' => ['nullable', 'string', 'max:80'],
            'placeType' => ['nullable', 'string', 'max:80'],
            'placeMoniker' => ['nullable', 'string', 'max:80'],
            'newFace' => ['nullable', 'boolean'],
            'capturedAt' => ['nullable', 'date'],
            'locationSource' => ['nullable', 'string', 'max:40'],
            'locationAccuracy' => ['nullable', 'numeric'],
            'time' => ['nullable', 'string', 'max:60'],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
        ]);

        $cat = $this->cats->createForUser($request->user(), $validated);

        return response()->json([
            'cat' => $cat->toFrontendArray(),
        ], 201);
    }
}
