<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_from_the_contact_inbox(): void
    {
        $this->get(route('admin.contact-messages.index'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_view_contact_messages_and_dashboard_count(): void
    {
        $admin = User::factory()->create();
        ContactMessage::factory()->create([
            'name' => 'Siti <script>alert(1)</script>',
            'email' => 'siti@example.com',
            'message' => 'Mohon info <script>alert(2)</script>',
        ]);

        $this->withSession(['admin_id' => $admin->id])
            ->get(route('admin.contact-messages.index'))
            ->assertOk()
            ->assertSee('Pesan Masuk')
            ->assertSee('Siti &lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertSee('mailto:siti@example.com', false)
            ->assertSee('Mohon info &lt;script&gt;alert(2)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<script>alert(2)</script>', false);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Total Pesan Masuk')
            ->assertViewHas('contactMessageCount', 1);
    }
}
