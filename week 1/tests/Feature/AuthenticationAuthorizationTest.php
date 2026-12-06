<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_receives_user_role(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Regular User',
            'email' => 'regular@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'role' => 'admin',
        ])->assertRedirect(route('courses.index'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'regular@example.com',
            'role' => 'user',
        ]);
    }

    public function test_login_logout_and_protected_routes(): void
    {
        $user = User::factory()->create([
            'email' => 'login@example.com',
            'password' => Hash::make('Password123'),
        ]);

        $this->get(route('courses.index'))
            ->assertRedirect(route('login'));

        $this->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'Password123',
        ])->assertRedirect(route('courses.index'));

        $this->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_users_only_manage_their_own_courses_but_admin_manages_all(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $admin = User::factory()->create(['role' => 'admin']);

        $owned = $owner->courses()->create([
            'name' => 'Owned Course',
            'description' => 'Owner course',
            'duration' => 4,
            'fee' => 100,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $this->actingAs($other)
            ->get(route('courses.show', $owned))
            ->assertForbidden();

        $this->actingAs($admin)
            ->get(route('courses.show', $owned))
            ->assertOk();

        $this->actingAs($owner)
            ->get(route('courses.index'))
            ->assertSee('Owned Course');
    }
}
