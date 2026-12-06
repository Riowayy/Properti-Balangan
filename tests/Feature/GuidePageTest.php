<?php

namespace Tests\Feature;

use Tests\TestCase;

class GuidePageTest extends TestCase
{
    public function test_guide_provides_the_approved_admin_contact_and_review_guidance(): void
    {
        config(['services.admin_whatsapp_number' => '12025550101']);

        $this->get('/panduan')
            ->assertOk()
            ->assertSee('https://wa.me/12025550101?text=halo%20ka%2C%20saya%20mau%20promosikan%20properti%20saya', false)
            ->assertSee('pemeriksaan atau revisi')
            ->assertSee('bukan pemeriksaan legalitas atau inspeksi fisik')
            ->assertDontSee('guide-breadcrumbs', false)
            ->assertDontSee('Kontak WhatsApp admin belum tersedia.');

        config(['services.admin_whatsapp_number' => 'invalid']);
        $this->get('/panduan')->assertOk()->assertDontSee('https://wa.me/', false);
    }
}
