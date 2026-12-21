<?php

namespace Tests\Feature;

use App\View\Components\NavigationChoices;
use App\View\Components\NavigationChoicesOffline;
use Tests\Concerns\RefreshesIsolatedMariaDb;
use Tests\TestCase;

class PublicNavigationTest extends TestCase
{
    use RefreshesIsolatedMariaDb;

    public function test_choices_navigation_cleanup_is_registered_once(): void
    {
        foreach ([new NavigationChoices, new NavigationChoicesOffline] as $component) {
            $template = $component->render();
            $this->assertSame(1, substr_count($template, '{ once: true }'));
            $this->assertSame(1, substr_count($template, "document.addEventListener('livewire:navigating'"));
        }
    }

    public function test_public_navigation_uses_livewire_and_keeps_external_contact_normal(): void
    {
        config(['services.admin_whatsapp_number' => '12025550101']);

        $this->get('/panduan')->assertOk()->assertSee('wire:navigate', false)
            ->assertSee('target="_blank"', false)
            ->assertSee('https://wa.me/12025550101', false);
    }
}
