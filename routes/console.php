<?php

use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function (): void {
    $this->comment('Keep exploring your neighborhood.');
})->purpose('Display an encouraging message');
