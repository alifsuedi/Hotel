<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomsTableSeeder extends Seeder
{
    public function run(): void
    {
        // Disable foreign key checks temporarily
        \DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Room::truncate();
        \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        Room::create([
            'title' => 'Deluxe Double',
            'description' => 'Kamar nyaman dengan tempat tidur double dan pemandangan kota. Dilengkapi dengan AC, TV LED, Wi-Fi gratis, dan kamar mandi modern dengan bathtub.',
            'price' => 450000,
            'capacity' => 2,
            'image' => 'https://images.unsplash.com/photo-1611892440504-42a792e24d32?w=800&h=600&fit=crop',
        ]);

        Room::create([
            'title' => 'Family Suite',
            'description' => 'Ruang luas untuk keluarga sampai 4 orang. Terdiri dari 2 kamar tidur, ruang tamu, pantry mini, dan balkon pribadi dengan pemandangan kolam renang.',
            'price' => 850000,
            'capacity' => 4,
            'image' => 'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=800&h=600&fit=crop',
        ]);

        Room::create([
            'title' => 'Single Economy',
            'description' => 'Pilihan ekonomis untuk pelancong tunggal. Compact namun nyaman dengan semua fasilitas dasar: AC, Wi-Fi, TV, dan meja kerja.',
            'price' => 250000,
            'capacity' => 1,
            'image' => 'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=800&h=600&fit=crop',
        ]);

        Room::create([
            'title' => 'Presidential Suite',
            'description' => 'Kamar mewah dengan fasilitas premium. Living room terpisah, jacuzzi, king bed, minibar lengkap, dan butler service 24 jam.',
            'price' => 1500000,
            'capacity' => 2,
            'image' => 'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=800&h=600&fit=crop',
        ]);

        Room::create([
            'title' => 'Twin Bed Standard',
            'description' => 'Kamar dengan 2 single bed, cocok untuk teman atau colleague. Desain modern minimalis dengan workspace yang nyaman.',
            'price' => 400000,
            'capacity' => 2,
            'image' => 'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=800&h=600&fit=crop',
        ]);

        Room::create([
            'title' => 'Honeymoon Suite',
            'description' => 'Kamar romantis untuk pasangan. King bed dengan canopy, bathtub dengan pemandangan, dekorasi romantis, dan complimentary wine.',
            'price' => 1200000,
            'capacity' => 2,
            'image' => 'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=800&h=600&fit=crop',
        ]);
    }
}
