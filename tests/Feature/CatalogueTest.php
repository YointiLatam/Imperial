<?php

namespace Tests\Feature;

use Tests\TestCase;

class CatalogueTest extends TestCase
{
    public function test_catalogue_renders_novelties_and_blade_card_templates(): void
    {
        $response = $this->get('/')->assertOk()->assertSee('Novedades para tu flota')
            ->assertSee('type="text" id="oem-filter"', false)->assertSee('FUERA DE STOCK');
        $this->assertSame(9, substr_count($response->getContent(), 'data-product-template='));
        $beforeTemplates = explode('<template data-product-template=', $response->getContent())[0];
        $this->assertSame(3, substr_count($beforeTemplates, 'class="product-card"'));
        $response->assertSee('Consultar compatibilidad · Motor y filtración');
    }

    public function test_product_card_links_to_detail_and_escapes_content(): void
    {
        $catalog = json_decode(file_get_contents(resource_path('data/catalog.json')), true, 512, JSON_THROW_ON_ERROR);
        $product = $catalog['products'][0];
        $product['name'] = '<script>alert(1)</script>';
        $this->blade('<x-producto-card :producto="$product" />', ['product' => $product])
            ->assertSee('/producto?producto=IMP-FR-001', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert(1)</script>', false);
    }
}
