<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_displays_the_catster_app(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Catster')
            ->assertSee('Cat spots near you');
    }
}
