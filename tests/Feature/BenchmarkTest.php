<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class BenchmarkTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_benchmark_page_shows_the_jit_settings(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/benchmark')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/benchmark')
                ->has('jit.status')
                ->where('result', null));
    }

    public function test_the_benchmark_runs_on_request(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/benchmark?run=1')
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page
                ->component('admin/benchmark')
                ->where('result.pixels', 480 * 320)
                ->has('result.milliseconds'));
    }

    public function test_guests_cannot_run_it(): void
    {
        $this->get('/admin/benchmark?run=1')->assertRedirect('/login');
    }
}
