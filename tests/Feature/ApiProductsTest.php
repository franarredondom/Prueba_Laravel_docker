<?php

test('GET /api/products responde 200', function () {
    $response = $this->get('/api/products');
    $response->assertStatus(200)
             ->assertJsonFragment(['name' => 'Producto A']);
});
