<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show($id)
    {
        // Dummy Data
        $product = [
            'id' => $id,
            'name' => 'Mobile Legends Diamond',
            'category' => 'Game Topup',
            'image' => 'https://img.icons8.com/color/96/mobile-legends.png',
            'description' => 'Instant diamond top up for Mobile Legends. Fast, cheap and reliable.',
        ];

        $denoms = [
            ['id' => 1, 'amount' => '5 Diamonds', 'price' => 1500, 'bestValue' => false],
            ['id' => 2, 'amount' => '12 Diamonds', 'price' => 3500, 'bestValue' => false],
            ['id' => 3, 'amount' => '50 Diamonds', 'price' => 15600, 'bestValue' => true],
            ['id' => 4, 'amount' => '150 Diamonds', 'price' => 45000, 'bestValue' => false],
        ];

        return Inertia::render('ProductDetail', [
            'product' => $product,
            'denoms' => $denoms
        ]);
    }
}
