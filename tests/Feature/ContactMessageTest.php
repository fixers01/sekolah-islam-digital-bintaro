<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    public function test_contact_message_is_sent_to_the_school(): void
    {
        Mail::fake();

        $response = $this->from(route('kontak'))->post(route('kontak.send'), [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'message' => 'Saya ingin mengetahui informasi pendaftaran.',
        ]);

        $response->assertRedirect(route('kontak'));
        $response->assertSessionHas('status', 'Pesan berhasil dikirim.');

        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail): bool {
            return $mail->hasTo('info@sidb.sch.id')
                && $mail->hasReplyTo('siti@example.com')
                && $mail->hasSubject('Pesan dari website SIDB');
        });
    }

    public function test_contact_message_requires_all_fields(): void
    {
        Mail::fake();

        $response = $this->from(route('kontak'))->post(route('kontak.send'), []);

        $response->assertRedirect(route('kontak'));
        $response->assertSessionHasErrors(['name', 'email', 'message']);
        Mail::assertNothingOutgoing();
    }
}
