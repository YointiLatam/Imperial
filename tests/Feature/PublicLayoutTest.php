<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicLayoutTest extends TestCase
{
    public function test_public_pages_share_header_footer_and_whatsapp(): void
    {
        config(['site.whatsapp_number' => '51964451902', 'site.socials' => []]);
        foreach (['/', '/ingresar', '/producto?producto=IMP-NV-001'] as $path) {
            $this->get($path)->assertOk()->assertSee('class="brand"', false)
                ->assertSee('site-footer')->assertSee('floating-whatsapp-link')
                ->assertSee('https://wa.me/51964451902', false)->assertDontSee('class="footer-socials"', false);
        }
    }

    public function test_only_configured_social_links_are_visible(): void
    {
        config(['site.socials' => ['instagram' => 'https://www.instagram.com/imperial', 'facebook' => null, 'whatsapp' => '']]);
        $this->get('/')->assertOk()->assertSee('https://www.instagram.com/imperial', false)
            ->assertSee('class="footer-socials"', false)->assertDontSee('title="Facebook"', false);
    }

    public function test_missing_whatsapp_number_does_not_link_to_a_fake_number(): void
    {
        config(['site.whatsapp_number' => null]);
        $this->get('/ingresar')->assertOk()->assertSee('floating-whatsapp-button')
            ->assertDontSee('https://wa.me/', false);
    }

    public function test_landing_menu_targets_existing_sections(): void
    {
        $response = $this->get('/');
        foreach (['inicio', 'catalogo', 'marcas', 'nosotros', 'contacto'] as $section) {
            $response->assertSee('href="#'.$section.'"', false)->assertSee('id="'.$section.'"', false);
        }
    }
}
