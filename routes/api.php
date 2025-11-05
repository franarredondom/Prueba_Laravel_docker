<?php

use Illuminate\Support\Facades\Route;

Route::get('/products', function () {
    return response()->json([
        ['id' => 1, 'name' => 'Producto A', 'price' => 10000],
        ['id' => 2, 'name' => 'Producto B', 'price' => 15000],
    ]);
});

Route::get('/orders', function () {
    return response()->json([
        ['id' => 1, 'product_id' => 1, 'quantity' => 2],
        ['id' => 2, 'product_id' => 2, 'quantity' => 1],
    ]);
});

Route::get('/customers', function () {
    return response()->json([
        ['id' => 1, 'name' => 'Cliente 1', 'email' => 'cliente1@example.com'],
        ['id' => 2, 'name' => 'Cliente 2', 'email' => 'cliente2@example.com'],
    ]);
});
