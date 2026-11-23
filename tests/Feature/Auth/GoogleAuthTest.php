<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Contracts\User as SocialiteUser;
use Laravel\Socialite\Facades\Socialite;
use Mockery;
use Tests\TestCase;

class GoogleAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_callback_creates_new_customer_and_logs_in(): void
    {
        $abstractUser = Mockery::mock(SocialiteUser::class);
        $abstractUser->shouldReceive('getId')->andReturn('google-123456');
        $abstractUser->shouldReceive('getName')->andReturn('Pengunjung Baru Google');
        $abstractUser->shouldReceive('getEmail')->andReturn('google.user@nicepark.test');
        $abstractUser->shouldReceive('getAvatar')->andReturn('https://example.com/avatar.jpg');

        Socialite::shouldReceive('driver->user')->andReturn($abstractUser);

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('orders.index'));
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'email' => 'google.user@nicepark.test',
            'google_id' => 'google-123456',
            'role' => 'customer',
        ]);
    }

    public function test_google_callback_links_existing_user_by_email_and_preserves_role(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin.google@nicepark.test',
        ]);

        $abstractUser = Mockery::mock(SocialiteUser::class);
        $abstractUser->shouldReceive('getId')->andReturn('google-admin-999');
        $abstractUser->shouldReceive('getName')->andReturn($admin->name);
        $abstractUser->shouldReceive('getEmail')->andReturn($admin->email);
        $abstractUser->shouldReceive('getAvatar')->andReturn('https://example.com/admin.jpg');

        Socialite::shouldReceive('driver->user')->andReturn($abstractUser);

        $response = $this->get(route('auth.google.callback'));

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin->fresh());
        $this->assertEquals('google-admin-999', $admin->fresh()->google_id);
        $this->assertEquals('admin', $admin->fresh()->role);
    }
}
