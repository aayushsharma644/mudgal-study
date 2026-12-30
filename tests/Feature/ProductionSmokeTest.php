<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/* START: ProductionSmokeTest - Verifies public pages, security headers, auth gates, and AI route throttling */
class ProductionSmokeTest extends TestCase
{
    public function test_public_pages_return_200_with_security_headers(): void
    {
        foreach (['/', '/explore', '/pricing', '/exams/gate-ese', '/tracks/gate-cs', '/login', '/register'] as $uri) {
            $response = $this->get($uri);

            $response->assertStatus(200);
            $response->assertHeader('X-Content-Type-Options', 'nosniff');
            $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
            $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        }
    }

    public function test_guest_is_redirected_from_student_dashboard(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_expensive_ai_routes_have_throttle_middleware(): void
    {
        $aiRouteNames = [
            'notebook.chat',
            'notebook.studio',
            'workspace.topic.regenerate',
            'workspace.quiz.generate',
            'workspace.topic.doubt',
            'workspace.topic.flashcards',
            'workspace.study-plan',
            'workspace.topic.viva',
        ];

        foreach ($aiRouteNames as $name) {
            $route = Route::getRoutes()->getByName($name);
            $this->assertNotNull($route, "Missing route: {$name}");
            $this->assertContains('throttle:20,1', $route->gatherMiddleware(), "Route {$name} missing throttle:20,1");
        }
    }
}
/* END: ProductionSmokeTest */
