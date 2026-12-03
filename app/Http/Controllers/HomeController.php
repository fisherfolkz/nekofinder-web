<?php

namespace App\Http\Controllers;

use App\Repositories\AchievementRepository;
use App\Repositories\CatRepository;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request, CatRepository $cats, AchievementRepository $achievements): View
    {
        return view('welcome', [
            'appName' => config('app.name', 'Catster'),
            'account' => $request->user()->only(['id', 'name']),
            'initialCats' => $cats->forUser($request->user())->values(),
            'initialAchievements' => $achievements->forUser($request->user())->values(),
        ]);
    }
}
