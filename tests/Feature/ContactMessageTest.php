<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_message_is_saved_to_the_admin_inbox(): void
    {
        $response = $this->from(route('kontak'))->post(route('kontak.send'), [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'message' => 'Saya ingin mengetahui informasi pendaftaran.',
        ]);

        $response->assertRedirect(route('kontak'));
        $response->assertSessionHas('status', 'Pesan berhasil dikirim dan masuk ke inbox admin.');
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'message' => 'Saya ingin mengetahui informasi pendaftaran.',
        ]);
    }

    public function test_contact_message_requires_all_fields(): void
    {
        $response = $this->from(route('kontak'))->post(route('kontak.send'), []);

        $response->assertRedirect(route('kontak'));
        $response->assertSessionHasErrors(['name', 'email', 'message']);
        $this->assertDatabaseCount('contact_messages', 0);
    }
}
