<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiProductsTest extends TestCase
{
    /** @test */
    public function get_products_returns_ok()
    {
        $response = $this->get('/api/products');

        $response->assertStatus(200)
                 ->assertJsonFragment(['name' => 'Producto A']);
    }
}
