<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_homepage_can_be_loaded(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }
}
