<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $services = [
            [
                'name' => 'Paket Kelola Akun TikTok Affiliate',
                'category' => 'Manajemen Akun',
                'short_description' => 'Akun TikTok Anda dikelola penuh oleh tim kami: riset produk, produksi, upload, sampai laporan.',
                'description' => "Paket ini cocok untuk pemilik akun yang ingin akunnya aktif setiap hari tanpa harus memikirkan konten sendiri. Tim kami menentukan produk yang relevan dengan niche akun, menulis hook, merekam, mengedit, lalu mengunggah video sesuai jadwal.\n\nSetiap akun memiliki satu penanggung jawab yang memantau target bulanan. Di akhir bulan Anda menerima laporan performa berisi jumlah konten, views, klik, pesanan, dan komisi.",
                'features' => "Riset produk sesuai niche akun\nHingga 600 video per bulan\nPenulisan hook & caption\nPenanggung jawab akun khusus\nLaporan performa bulanan",
                'price' => 1500000,
                'price_unit' => 'per bulan',
                'image' => 'images/seed/service-tiktok.jpg',
            ],
            [
                'name' => 'Paket Kelola Akun Shopee Affiliate',
                'category' => 'Manajemen Akun',
                'short_description' => 'Optimasi Shopee Video dan link affiliate agar produk yang Anda promosikan lebih mudah ditemukan.',
                'description' => "Shopee Video kini menjadi salah satu kanal promosi yang paling cepat berkembang. Kami membantu Anda membangun akun Shopee affiliate dengan konten video pendek yang menonjolkan manfaat produk, bukan sekadar menampilkan barang.\n\nTim kami juga merapikan etalase dan koleksi produk agar penonton yang datang dari video langsung menemukan produk yang dicari.",
                'features' => "Produksi Shopee Video rutin\nPenyusunan koleksi & etalase produk\nPemilihan produk komisi tinggi\nLaporan klik & pesanan bulanan",
                'price' => 1200000,
                'price_unit' => 'per bulan',
                'image' => 'images/seed/service-shopee.jpg',
            ],
            [
                'name' => 'Produksi Video Review Produk',
                'category' => 'Produksi Konten',
                'short_description' => 'Video review 15–60 detik yang jujur, jelas, dan siap diunggah ke TikTok, Reels, maupun Shopee.',
                'description' => "Untuk brand atau seller yang membutuhkan konten review produk tanpa harus memiliki tim kreatif sendiri. Kirimkan sampel produk, kami buatkan video dengan format yang terbukti disukai penonton: hook kuat di awal, demo pemakaian, lalu ajakan membeli.\n\nSetiap video melalui satu kali revisi gratis dan dikirim dalam format vertikal 9:16 resolusi penuh.",
                'features' => "Durasi 15–60 detik format 9:16\nNaskah & hook disiapkan tim\nSatu kali revisi gratis\nFile siap upload ke berbagai platform",
                'price' => 75000,
                'price_unit' => 'per video',
                'image' => 'images/seed/service-video.jpg',
            ],
            [
                'name' => 'Live Streaming Jualan',
                'category' => 'Live Streaming',
                'short_description' => 'Host dan operator live berpengalaman untuk sesi jualan di TikTok Live atau Shopee Live.',
                'description' => "Live streaming adalah cara tercepat membangun kepercayaan pembeli. Kami menyediakan host yang komunikatif beserta operator yang mengatur etalase, voucher, dan komentar selama sesi berlangsung.\n\nSebelum live, tim menyiapkan rundown dan daftar produk unggulan. Setelah live, Anda menerima ringkasan jumlah penonton, produk terjual, dan catatan perbaikan untuk sesi berikutnya.",
                'features' => "Durasi 3 jam per sesi\nHost + operator live\nRundown & skrip promo\nRekap hasil setelah live",
                'price' => 350000,
                'price_unit' => 'per sesi',
                'image' => 'images/seed/service-live.jpg',
            ],
            [
                'name' => 'Kampanye Brand & Endorse',
                'category' => 'Kerja Sama Brand',
                'short_description' => 'Produk Anda dipromosikan serentak oleh jaringan akun affiliate yang kami kelola.',
                'description' => "Dengan lebih dari sepuluh akun aktif di berbagai niche — fashion, lifestyle, aksesoris, hingga elektronik — kami dapat menjalankan kampanye produk secara serentak agar jangkauannya lebih luas.\n\nKami bantu menentukan akun yang paling sesuai dengan target pasar produk Anda, menyusun jadwal tayang, dan menyerahkan laporan hasil kampanye di akhir periode.",
                'features' => "Promosi serentak di beberapa akun\nPemetaan akun sesuai target pasar\nJadwal tayang terencana\nLaporan hasil kampanye",
                'price' => 2500000,
                'price_unit' => 'per kampanye',
                'image' => 'images/seed/service-brand.jpg',
            ],
            [
                'name' => 'Kelas Affiliate Pemula',
                'category' => 'Konsultasi & Pelatihan',
                'short_description' => 'Belajar memulai affiliate dari nol: daftar akun, pilih produk, sampai membuat video pertama.',
                'description' => "Kelas praktik selama dua pertemuan untuk Anda yang ingin memulai affiliate tetapi belum tahu harus mulai dari mana. Materi disusun dari pengalaman tim kami mengelola akun setiap hari.\n\nPeserta langsung praktik membuat video pertama dan mendapat masukan dari mentor. Setelah kelas, peserta tergabung dalam grup diskusi untuk bertanya kapan saja.",
                'features' => "2 pertemuan praktik langsung\nMateri riset produk & hook\nReview video oleh mentor\nAkses grup diskusi alumni",
                'price' => 250000,
                'price_unit' => 'per orang',
                'image' => 'images/seed/service-kelas.jpg',
            ],
            [
                'name' => 'Konsultasi Strategi Affiliate',
                'category' => 'Konsultasi & Pelatihan',
                'short_description' => 'Sesi diskusi 30 menit untuk membedah akun Anda dan menentukan langkah perbaikan.',
                'description' => "Ceritakan kondisi akun atau produk Anda, kami bantu menganalisis apa yang perlu diperbaiki — mulai dari pemilihan niche, kualitas hook, hingga jadwal unggah.\n\nKonsultasi awal ini tidak dipungut biaya dan dapat dilakukan secara online.",
                'features' => "Sesi online 30 menit\nAnalisis singkat akun\nRekomendasi langkah perbaikan",
                'price' => 0,
                'price_unit' => 'per sesi',
                'image' => 'images/seed/service-konsultasi.jpg',
            ],
        ];

        foreach ($services as $service) {
            Service::updateOrCreate(
                ['slug' => Str::slug($service['name'])],
                $service + ['is_active' => true]
            );
        }
    }
}
