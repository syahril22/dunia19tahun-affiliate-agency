<?php

namespace Database\Seeders;

use App\Models\Gallery;
use Illuminate\Database\Seeder;

class GallerySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['Sesi Produksi Konten Fashion', 'Produksi Konten', 'Tim merekam rangkaian video outfit harian untuk akun fashion. Dalam satu sesi kami bisa menyelesaikan puluhan video pendek.', 'gallery-produksi-fashion.jpg', 3],
            ['Setup Studio Mini & Ring Light', 'Produksi Konten', 'Studio mini sederhana dengan ring light dan latar polos — cukup untuk menghasilkan video review yang terang dan rapi.', 'gallery-studio-mini.jpg', 10],
            ['Live Streaming Malam Payday', 'Live Streaming', 'Sesi live jualan saat tanggal gajian. Host dan operator bekerja sama menjawab komentar dan membagikan voucher.', 'gallery-live-payday.jpg', 14],
            ['Briefing Mingguan Tim', 'Kegiatan Tim', 'Setiap Senin pagi tim berkumpul untuk membahas target minggu ini dan produk yang akan diangkat.', 'gallery-briefing.jpg', 6],
            ['Evaluasi Performa Bulanan', 'Kegiatan Tim', 'Rapat evaluasi akhir bulan: membaca data views, klik, pesanan, dan komisi setiap akun.', 'gallery-evaluasi.jpg', 22],
            ['Unboxing Sampel Produk dari Brand', 'Produksi Konten', 'Sampel produk dari mitra brand dibuka dan dicoba langsung sebelum dibuatkan konten review.', 'gallery-unboxing.jpg', 18],
            ['Workshop Affiliate untuk Pemula', 'Event & Workshop', 'Kelas praktik bagi peserta yang baru memulai affiliate, dari pendaftaran akun sampai membuat video pertama.', 'gallery-workshop.jpg', 35],
            ['Pencapaian 1.000 Konten dalam Sebulan', 'Pencapaian', 'Momen tim berhasil mempublikasikan lebih dari seribu konten dalam satu bulan di seluruh akun.', 'gallery-1000-konten.jpg', 40],
            ['Penyusunan Kalender Konten', 'Kegiatan Tim', 'Kalender konten disusun di awal bulan agar setiap akun memiliki jadwal unggah yang jelas.', 'gallery-kalender-konten.jpg', 28],
        ];

        foreach ($items as [$title, $category, $description, $image, $daysAgo]) {
            Gallery::updateOrCreate(
                ['title' => $title],
                [
                    'category' => $category,
                    'description' => $description,
                    'image' => 'images/seed/' . $image,
                    'taken_at' => now()->subDays($daysAgo)->toDateString(),
                ]
            );
        }
    }
}
