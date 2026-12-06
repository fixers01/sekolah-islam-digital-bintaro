<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProfileTest extends TestCase
{
    public function test_profile_displays_expandable_school_details(): void
    {
        $response = $this->get('/profil');

        $response->assertOk()
            ->assertSee('<details', false)
            ->assertSee('Visi', false)
            ->assertSee('Misi', false)
            ->assertSee('Pendekatan Pendidikan', false)
            ->assertSee('siap menghadapi perkembangan teknologi serta tantangan masa depan', false);
    }
}
