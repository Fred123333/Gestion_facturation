<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingTest extends TestCase
{
    public function test_la_page_d_accueil_repond(): void
    {
        $this->get('/')->assertStatus(200);
    }
}
