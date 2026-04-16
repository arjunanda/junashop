<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Dummy Data
        $categories = [
            ['label' => 'Credit', 'href' => '/category/credit', 'color' => 'bg-slate-50', 'textColor' => 'text-slate-800', 'icon' => '...'],
            ['label' => 'Games', 'href' => '/category/games', 'color' => 'bg-slate-50', 'textColor' => 'text-slate-800', 'icon' => '...'],
            ['label' => 'Electricity', 'href' => '/category/electricity', 'color' => 'bg-slate-50', 'textColor' => 'text-slate-800', 'icon' => '...'],
        ];

        $featuredProducts = [
            ['id' => 1, 'name' => 'Mobile Legends 50D', 'category' => 'OFFICIAL RELOAD', 'price' => 15600, 'image' => 'https://img.icons8.com/color/96/mobile-legends.png', 'isHot' => true],
            ['id' => 2, 'name' => 'Telkomsel 10GB / 30D', 'category' => 'LOCAL DATA', 'price' => 92000, 'image' => 'https://img.icons8.com/color/96/telkomsel.png', 'isHot' => false],
            ['id' => 4, 'name' => 'Genesis Crystal 60', 'category' => 'GENSHIN TOPUP', 'price' => 145000, 'image' => 'https://img.icons8.com/color/96/genshin-impact.png', 'isHot' => true],
        ];

        return Inertia::render('Home', [
            'categories' => $categories,
            'featuredProducts' => $featuredProducts
        ]);
    }
}
