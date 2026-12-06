<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pages_redirect_guests_to_login(): void
    {
        $response = $this->get(route('admin.dashboard'));

        $response->assertRedirect(route('admin.login'));
    }

    public function test_admin_login_page_is_available_without_authentication(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Login Administrator')
            ->assertSee('Gunakan email dan kata sandi admin yang sudah dibuat.');
    }

    public function test_public_navigation_links_to_admin_login(): void
    {
        $this->get(route('beranda'))
            ->assertOk()
            ->assertSee(route('admin.login'), false)
            ->assertSee('Login Admin');
    }

    public function test_authenticated_admin_can_view_the_dashboard(): void
    {
        $admin = User::factory()->create();

        $this->withSession(['admin_id' => $admin->id])
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total Program')
            ->assertSee('Kelola Berita');
    }

    public function test_admin_can_log_in_and_log_out_with_a_hashed_password(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => Hash::make('A-long-test-password-123'),
        ]);

        $loginResponse = $this->post(route('admin.login.store'), [
            'email' => 'admin@example.test',
            'password' => 'A-long-test-password-123',
        ]);

        $loginResponse->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('admin_id', $admin->id);
        $this->assertNotSame('A-long-test-password-123', $admin->fresh()->password);

        $logoutResponse = $this->post(route('admin.logout'));

        $logoutResponse->assertRedirect(route('admin.login'))
            ->assertSessionMissing('admin_id');
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_invalid_password_does_not_authenticate_an_admin(): void
    {
        User::factory()->create([
            'email' => 'admin@example.test',
            'password' => Hash::make('A-long-test-password-123'),
        ]);

        $response = $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => 'admin@example.test',
                'password' => 'incorrect',
            ]);

        $response->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors(['email'])
            ->assertSessionMissing('admin_id');
    }
}
