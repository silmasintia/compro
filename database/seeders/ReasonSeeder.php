<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ReasonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('reasons')->insert([
            [
                'title' => 'Kualitas Terjamin',
                'subtitle' => 'Produk terbaik untuk Anda',
                'description' => 'Kami selalu memastikan produk dan layanan memiliki standar kualitas tinggi.',
                'icon' => 'fas fa-shield-alt',
                'order' => 1,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Harga Terjangkau',
                'subtitle' => 'Solusi hemat biaya',
                'description' => 'Memberikan layanan berkualitas dengan harga yang kompetitif.',
                'icon' => 'fas fa-tags',
                'order' => 2,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Tim Profesional',
                'subtitle' => 'Berpengalaman & Terpercaya',
                'description' => 'Didukung oleh tim yang ahli dan profesional di bidangnya.',
                'icon' => 'fas fa-user-tie',
                'order' => 3,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Layanan 24/7',
                'subtitle' => 'Siap membantu kapan saja',
                'description' => 'Tim support kami selalu siap melayani Anda kapan saja dibutuhkan.',
                'icon' => 'fas fa-headset',
                'order' => 4,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
