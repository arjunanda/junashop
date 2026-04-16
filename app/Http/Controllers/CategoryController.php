<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show($category)
    {
        // Dummy Data
        $groups = [
            ['id' => 'all', 'label' => 'ALL UNITS', 'icon' => 'M4 6h16M4 12h16M4 18h16'],
            ['id' => 'topup', 'label' => 'DIRECT RELOAD', 'icon' => 'M13 10V3L4 14h7v7l9-11h-7z'],
            ['id' => 'vouchers', 'label' => 'VOUCHER KEYS', 'icon' => 'M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z'],
        ];

        $products = [
            ['id' => 1, 'name' => 'Mobile Legends Diamond', 'category' => 'topup', 'price' => 15600, 'image' => 'https://img.icons8.com/color/96/mobile-legends.png', 'isHot' => true],
            ['id' => 4, 'name' => 'Genshin Impact Genesis', 'category' => 'topup', 'price' => 145000, 'image' => 'https://img.icons8.com/color/96/genshin-impact.png', 'isHot' => true],
            ['id' => 7, 'name' => 'Google Play Voucher', 'category' => 'vouchers', 'price' => 65000, 'image' => 'https://img.icons8.com/color/96/google-play.png', 'isHot' => true],
        ];

        return Inertia::render('Category', [
            'category' => $category,
            'groups' => $groups,
            'products' => $products
        ]);
    }
}
