<?php

namespace Database\Seeders;

use App\Models\Categories;
use App\Models\Products;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Cari kategori Game
        $gameCategory = Categories::where('slug', 'game')->first();

        if (!$gameCategory) {
            return;
        }

        $gameBrands = [
            'Ace Racer', 'AFK Journey', 'Age of Empires Mobile', 'Arena Breakout',
            'Arena Breakout: Infinite (PC)', 'Arena of Valor', 'Astral Guardians: Cyber Fantasy',
            'Be The King', 'Blood Strike', 'Call of Duty Mobile (Indonesia)', 'Castle Duels',
            'Delta Force', 'Dragon Raja', 'Dragonheir Silent Gods', 'Dynasty Warriors: Overlords',
            'EA SPORTS FC Mobile', 'Eggy Party', 'Farlight 84', 'Football Master 2', 'Free Fire',
            'Free Fire Global', 'Free Fire Max', 'Free Fire Max Global', 'Garena Undawn',
            'Genshin Impact', 'Growtopia', 'Honkai Impact 3', 'Honkai Star Rail',
            'Honor of Kings Global', 'Identity V', 'Infinite Borders', 'King of Avalon',
            'League of Legends', 'LifeAfter', 'Light of Thel: New Era', 'Likee', 'Lords Mobile',
            'Love and Deepspace', 'Magic Chess: Go Go', 'Magic Chess: Go Go (Global)', 'Marvel Duel',
            'Marvel Rivals', 'Metal Slug Awakening', 'Mobile Legends (Brazil)', 'Mobile Legends (Global)',
            'Mobile Legends (Malaysia)', 'Mobile Legends (Philippines)', 'Mobile Legends (Russia)',
            'Mobile Legends (Singapore)', 'Mobile Legends A', 'Mobile Legends B', 'Mobile Legends Gift',
            'NBA Infinite (Europe)', 'One Punch Man', 'Point Blank (ID)', 'PUBG : New State Mobile',
            'PUBG Mobile (GLOBAL)', 'PUBG Mobile (ID)', 'Ragnarok M Eternal Love (SEA)', 'Ragnarok Origin',
            'RagnaroK X Next Generation', 'Revelation Infinite Journey', 'Roblox Via Login', 'Sausage Man',
            'State of Survival: Zombie War', 'Steam Wallet Code', 'Super Sus', 'Tom and Jerry Chase',
            'Valorant', 'Voucher Garena Shell', 'Voucher Megaxus', 'Voucher PB Zepetto', 'Voucher PSN',
            'Voucher Razer Gold', 'Voucher Roblox', 'Voucher Valorant', 'Warp Plus', 'Watcher Of Realms',
            'Whiteout Survival', 'Zenless Zone Zero (ZZZ)', 'Zepeto'
        ];

        foreach ($gameBrands as $brand) {
            Products::updateOrCreate(
            ['code_name' => $brand],
            [
                'category_id' => $gameCategory->id,
                'name' => $brand, // Default to the brand code as name for now
                'slug' => Str::slug($brand),
                'description' => 'Top up ' . $brand . ' murah dan cepat.',
                'thumbnail' => 'https://img.icons8.com/color/96/generic-game.png'
            ]
            );
        }
    }
}