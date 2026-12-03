<?php

namespace Tests\Feature;

use Tests\TestCase;

class ProductDetailTest extends TestCase
{
    public function test_detail_uses_public_view_and_shared_product_cards(): void
    {
        config(['site.whatsapp_number' => '51964451902']);
        $response = $this->get('/producto?producto=IMP-FR-001');
        $response->assertOk()->assertViewIs('public.producto')
            ->assertSee('data-whatsapp-number="51964451902"', false)
            ->assertSee('Productos similares')->assertSee('site-footer');
        $this->assertSame(9, substr_count($response->getContent(), 'data-similar-template='));
        $this->assertSame(9, substr_count($response->getContent(), 'class="product-card"'));
        $response->assertDontSee('S/')->assertDontSee('Precio');
    }
}
