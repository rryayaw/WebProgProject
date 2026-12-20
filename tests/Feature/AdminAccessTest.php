<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_sent_to_login(): void
    {
        $this->get('/admin')->assertRedirect('/login');
    }

    public function test_regular_users_get_403(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin')
            ->assertForbidden()
            ->assertSee('Only admins can access this page.');
    }

    public function test_admins_can_open_the_admin_area(): void
    {
        $this->actingAs(User::factory()->admin()->create())
            ->get('/admin')
            ->assertOk()
            ->assertSee('Catalog health')
            ->assertSee(route('admin.games.create'), false);
    }

    public function test_only_admins_see_the_admin_nav_link(): void
    {
        $adminLink = 'href="'.route('admin.index').'"';

        $this->actingAs(User::factory()->create())->get('/')->assertDontSee($adminLink, false);
        $this->actingAs(User::factory()->admin()->create())->get('/')->assertSee($adminLink, false);
    }
}
