<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_articles_api_route_is_registered(): void
    {
        $hasArticlesRoute = collect(Route::getRoutes())->contains(function ($route) {
            return in_array('GET', $route->methods(), true) && $route->uri() === 'api/v1/articles';
        });

        $this->assertTrue($hasArticlesRoute);
    }
}
