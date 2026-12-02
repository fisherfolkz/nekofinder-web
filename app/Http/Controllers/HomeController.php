<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke(Request $request): View
    {
        return view('welcome', [
            'appName' => config('app.name', 'Catster'),
            'account' => $request->user()->only(['id', 'name']),
        ]);
    }
}
