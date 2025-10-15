<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Slider;
use App\Models\AboutSection;
use App\Models\Product;
use App\Models\Fund;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@pfimegalife.local',
            'password' => Hash::make('password'),
        ]);

        Slider::create([
            'title' => 'Cara Baru Untuk Dapatkan Proteksi Asuransi Lewat Genggaman Tangan',
            'description' => 'Mulai dari beli polis sesuai kebutuhan sampai claim semua bisa di Way.ID!',
            'image' => 'slider1.jpg',
            'button_text' => 'COBA SEKARANG!',
            'button_link' => 'https://www.way.id',
            'order' => 1,
            'is_active' => true,
        ]);

        Slider::create([
            'title' => 'Kesempatan Berkarya Bersama PFI Mega Life',
            'description' => null,
            'image' => 'slider2.jpg',
            'button_text' => 'Lihat Lowongan',
            'button_link' => '#',
            'order' => 2,
            'is_active' => true,
        ]);

        Slider::create([
            'title' => 'Perencanaan Keuangan Untuk Keluarga Anda',
            'description' => null,
            'image' => 'slider3.jpg',
            'button_text' => 'Kebutuhan Syariah',
            'button_link' => '#',
            'order' => 3,
            'is_active' => true,
        ]);

        AboutSection::create([
            'title' => 'SEJARAH PFI MEGA LIFE',
            'content' => 'Dengan memanfaatkan pengalaman Grup CT Corpora di industri asuransi jiwa, PFI Mega Life berkomitmen untuk menyediakan solusi investasi, tabungan, dan solusi proteksi asuransi yang paling baik kepada nasabah dan keluarga di tanah air, dengan menawarkan variasi produk dan layanan yang dirancang untuk memanfaatkan memenuhi kebutuhan keuangan para nasabah Indonesia yang beragam',
            'image' => 'about.jpg',
            'button_text' => 'Profil Kami',
            'button_link' => '#',
        ]);

        Product::create([
            'name' => 'Kebutuhan Proteksi',
            'description' => 'Solusi Perlindungan dan Rasa Aman Bagi keluarga',
            'image' => 'product1.jpg',
            'category' => 'Proteksi',
            'link' => '#',
            'order' => 1,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Investasi Jangka Panjang',
            'description' => 'Solusi Investasi untuk Masa Depan Cerah',
            'image' => 'product2.jpg',
            'category' => 'Investasi',
            'link' => '#',
            'order' => 2,
            'is_active' => true,
        ]);

        Product::create([
            'name' => 'Kebutuhan Syariah',
            'description' => 'Solusi Keuangan Sesuai Prinsip Syariah',
            'image' => 'product3.jpg',
            'category' => 'Syariah',
            'link' => '#',
            'order' => 3,
            'is_active' => true,
        ]);

        Fund::create([
            'name' => 'PFI Mega Life Equity Fund (MPEF)',
            'code' => 'MPEF',
            'currency' => 'IDR',
            'nav_unit' => 995.4352,
            'total_unit' => 517401353,
            'aum' => 515039519053,
            'type' => 'Equity',
            'order' => 1,
            'is_active' => true,
        ]);

        Fund::create([
            'name' => 'PFI Mega Life Fixed Income Fund (MPLP)',
            'code' => 'MPLP',
            'currency' => 'IDR',
            'nav_unit' => 1716.5346,
            'total_unit' => 95955786,
            'aum' => 164711426056,
            'type' => 'Fixed Income',
            'order' => 2,
            'is_active' => true,
        ]);

        Fund::create([
            'name' => 'PFI Mega Life Balanced Fund (MPBF)',
            'code' => 'MPBF',
            'currency' => 'IDR',
            'nav_unit' => 1219.0797,
            'total_unit' => 27227550,
            'aum' => 33192553740,
            'type' => 'Balanced',
            'order' => 3,
            'is_active' => true,
        ]);

        Fund::create([
            'name' => 'PFI Mega Life USD Money Market Fund',
            'code' => 'MPUSD',
            'currency' => 'USD',
            'nav_unit' => 0.9456,
            'total_unit' => 430014,
            'aum' => 406621,
            'type' => 'Money Market',
            'order' => 4,
            'is_active' => true,
        ]);
    }
}
