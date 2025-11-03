<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Faq;

class FaqSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Faq::insert([
            [
                'question' => 'Bagaimana cara order?',
                'answer'   => 'Anda bisa order langsung melalui website di menu Services atau hubungi admin via WhatsApp.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Apakah ada garansi produk?',
                'answer'   => 'Ya, kami memberikan garansi resmi 1 tahun untuk semua produk.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Apakah melayani pengiriman luar kota?',
                'answer'   => 'Kami melayani pengiriman ke seluruh Indonesia melalui ekspedisi terpercaya.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Metode pembayaran apa saja yang tersedia?',
                'answer'   => 'Kami menerima transfer bank, kartu kredit, dan e-wallet seperti OVO, GoPay, serta Dana.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'question' => 'Apakah bisa request custom produk?',
                'answer'   => 'Tentu, silakan hubungi tim kami untuk mendiskusikan kebutuhan custom Anda.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}