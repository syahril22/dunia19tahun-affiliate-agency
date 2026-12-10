<?php

namespace Database\Seeders;

use App\Models\AffiliateAccount;
use Illuminate\Database\Seeder;

class AffiliateAccountSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = [
            [
                'account_name' => 'Semuakitaspil',
                'username' => '@semuakitaspill',
                'platform' => 'TikTok',
                'niche' => 'Fashion & Elektronik',
                'target_audience' => 'Pria & Wanita usia 18-30 tahun',
                'responsible_person' => 'Syahril Sobirin',
                'monthly_target' => 1500,
                'status' => 'Aktif',
                'profile_image' => 'akun2.jpg',
                'description' => 'Konten outfit harian pria wanita, rekomendasi pakaian, dan kebutuhan sehari-hari.',
            ],
            [
                'account_name' => 'Disepilsemua',
                'username' => '@akusepilsemua',
                'platform' => 'TikTok',
                'niche' => 'Lifestyle',
                'target_audience' => 'Pria & Wanita usia 18-30 tahun',
                'responsible_person' => 'Hafidz',
                'monthly_target' => 1500,
                'status' => 'Aktif',
                'profile_image' => 'akun1.jpg',
                'description' => 'Rekomendasi kebutuhan sehari-hari.',
            ],
            [
                'account_name' => 'Ss10m2027',
                'username' => '@ss10m2027',
                'platform' => 'TikTok',
                'niche' => 'Fashion Wanita',
                'target_audience' => 'Wanita usia 18-35 tahun',
                'responsible_person' => 'Ifara Putri',
                'monthly_target' => 600,
                'status' => 'Aktif',
                'profile_image' => 'akun5.jpg',
                'description' => 'Konten rekomendasi outfit wanita dari atasan hingga aksesoris',
            ],
            [
                'account_name' => 'Techluck.store',
                'username' => '@techluck.store',
                'platform' => 'TikTok',
                'niche' => 'Aksesoris',
                'target_audience' => 'Pria & Wanita usia 18-35 tahun',
                'responsible_person' => 'Tyo Saputra',
                'monthly_target' => 600,
                'status' => 'Aktif',
                'profile_image' => 'akun4.jpg',
                'description' => 'Konten Rekomendasi produk aksesoris.',
            ],
            [
                'account_name' => 'Masberkacamata',
                'username' => '@masberkacamata01',
                'platform' => 'TikTok',
                'niche' => 'Sepatu',
                'target_audience' => 'Pria dan wanita usia 17-35 tahun',
                'responsible_person' => 'Mario',
                'monthly_target' => 800,
                'status' => 'Aktif',
                'profile_image' => 'akun3.jpg',
                'description' => 'Konten rekomendasi sepatu, perbandingan model, dan inspirasi gaya.',
            ],
            [
                'account_name' => '5M2027',
                'username' => '@sifaawaliah50',
                'platform' => 'Shopee',
                'niche' => 'Fashion',
                'target_audience' => 'Pria & Wanita usia 18-35 tahun',
                'responsible_person' => 'Nadia Putri',
                'monthly_target' => 400,
                'status' => 'Aktif',
                'profile_image' => 'akun6.jpg',
                'description' => 'Rekomendasi fashion, tas harian, tas kerja, dan aksesori fashion.',
            ],
            [
                'account_name' => 'Mariovidairy',
                'username' => '@mariovidairy',
                'platform' => 'TikTok',
                'niche' => 'Fashion',
                'target_audience' => 'Pria & Wanita usia 18-35 tahun',
                'responsible_person' => 'Angga Wijaya',
                'monthly_target' => 400,
                'status' => 'Aktif',
                'profile_image' => 'akun7.jpg',
                'description' => 'Rekomendasi fashion, tas harian, tas kerja, dan aksesori fashion.',
            ],
            [
                'account_name' => 'Ifaraap876',
                'username' => '@Ifaraap876',
                'platform' => 'TikTok',
                'niche' => 'Fashion',
                'target_audience' => 'Pria & Wanita usia 18-35 tahun',
                'responsible_person' => 'Melani Aditama',
                'monthly_target' => 400,
                'status' => 'Aktif',
                'profile_image' => 'akun8.jpg',
                'description' => 'Rekomendasi fashion, tas harian, tas kerja, dan aksesori fashion.',
            ],
            [
                'account_name' => 'Papagoy',
                'username' => '@agoyyp',
                'platform' => 'TikTok',
                'niche' => 'Fashion',
                'target_audience' => 'Pria & Wanita usia 18-35 tahun',
                'responsible_person' => 'Asep Badrudin',
                'monthly_target' => 400,
                'status' => 'Aktif',
                'profile_image' => 'akun9.jpg',
                'description' => 'Rekomendasi fashion, tas harian, tas kerja, dan aksesori fashion.',
            ],
            [
                'account_name' => 'Stmaryam',
                'username' => '@maryam0403',
                'platform' => 'TikTok',
                'niche' => 'Lifestyle',
                'target_audience' => 'Pria & Wanita usia 18-30 tahun',
                'responsible_person' => 'Siti Maryam',
                'monthly_target' => 1500,
                'status' => 'Aktif',
                'profile_image' => 'akun10.jpg',
                'description' => 'Rekomendasi kebutuhan sehari-hari.',
            ],
        ];


        AffiliateAccount::query()->delete();

        foreach ($accounts as $account) {
            AffiliateAccount::create($account);
        }
    }
}

