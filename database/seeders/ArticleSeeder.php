<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $articles = [
            [
                'title' => '7 Cara Membuat Hook 3 Detik Pertama yang Bikin Penonton Bertahan',
                'category' => 'Strategi Konten',
                'thumbnail' => 'article-hook.jpg',
                'days' => 2,
                'excerpt' => 'Tiga detik pertama menentukan apakah penonton lanjut menonton atau langsung scroll. Ini tujuh pola hook yang rutin kami pakai di akun-akun Dunia19Tahun.',
                'content' => <<<'TXT'
Di TikTok maupun Shopee Video, penonton memutuskan dalam hitungan detik apakah sebuah video layak ditonton. Karena itu tim kami selalu menulis hook terlebih dahulu sebelum menentukan alur video. Hook yang kuat membuat orang berhenti, dan orang yang berhenti punya peluang lebih besar untuk mengklik keranjang kuning.

Pertama, mulai dari masalah. Kalimat seperti "Kaos kamu cepat melar setelah dicuci?" langsung menyentuh pengalaman penonton. Mereka merasa video ini berbicara tentang dirinya.

Kedua, tunjukkan hasil di awal. Untuk produk fashion, tampilkan outfit yang sudah jadi terlebih dahulu, baru jelaskan potongan-potongannya. Penonton tertarik pada hasil akhir, bukan proses.

Ketiga, gunakan angka yang spesifik. "3 celana di bawah 100 ribu yang cocok buat kerja" terasa lebih meyakinkan daripada "celana murah buat kerja".

Keempat, buat kontras. Bandingkan sebelum dan sesudah, mahal dan murah, atau cara salah dan cara benar. Otak kita secara alami tertarik pada perbedaan.

Kelima, pakai pertanyaan yang memancing rasa penasaran, misalnya "Kenapa barang ini sold out terus?". Jangan langsung menjawab di detik pertama.

Keenam, gerakan visual yang tidak biasa. Membuka kemasan dengan cepat, melempar produk ke kamera, atau zoom mendadak membantu menghentikan jempol yang sedang scroll.

Ketujuh, uji dan catat. Di Dunia19Tahun setiap hook dicatat bersama data views dan klik di halaman performa konten. Dari situ kami tahu pola mana yang paling cocok untuk tiap akun, lalu memperbanyak pola yang berhasil.

Hook bukan trik sekali pakai. Ia adalah kebiasaan yang dilatih setiap hari. Semakin sering ditulis dan diuji, semakin tajam insting kita membaca apa yang membuat penonton berhenti.
TXT,
            ],
            [
                'title' => 'Panduan Lengkap Daftar TikTok Affiliate untuk Pemula',
                'category' => 'Tutorial',
                'thumbnail' => 'article-daftar-tiktok.jpg',
                'days' => 6,
                'excerpt' => 'Langkah demi langkah memulai TikTok Affiliate: menyiapkan akun, memenuhi syarat, sampai menambahkan produk pertama ke etalase.',
                'content' => <<<'TXT'
Banyak calon kreator yang tertarik dengan affiliate tetapi bingung memulai dari mana. Artikel ini merangkum langkah yang biasa kami ajarkan di Kelas Affiliate Pemula.

Langkah pertama adalah menentukan niche. Pilih satu tema yang Anda kuasai atau sukai, misalnya fashion wanita, aksesoris gadget, atau kebutuhan rumah tangga. Akun dengan tema yang jelas lebih mudah dikenali algoritma dan lebih dipercaya penonton.

Langkah kedua, siapkan profil akun. Gunakan foto profil yang jelas, nama yang mudah diingat, dan bio singkat yang menjelaskan isi akun. Pastikan akun sudah beralih ke akun bisnis atau kreator sesuai ketentuan platform.

Langkah ketiga, penuhi persyaratan program. Setiap platform memiliki syarat minimum seperti usia pemilik akun dan jumlah pengikut. Syarat ini dapat berubah, jadi selalu cek halaman resmi TikTok Shop sebelum mendaftar.

Langkah keempat, ajukan pendaftaran melalui menu TikTok Shop for Creator dan lengkapi data diri serta rekening pencairan komisi. Proses verifikasi biasanya memerlukan waktu beberapa hari.

Langkah kelima, pilih produk pertama. Masuk ke marketplace produk, gunakan filter kategori sesuai niche, lalu perhatikan rating toko, jumlah terjual, dan persentase komisi. Tambahkan beberapa produk ke etalase.

Langkah terakhir, buat video pertama. Jangan menunggu sempurna. Rekam produk dengan pencahayaan yang cukup, tulis hook yang jelas, lalu sematkan keranjang kuning. Konsistensi lebih penting daripada kesempurnaan, terutama di bulan-bulan awal.
TXT,
            ],
            [
                'title' => 'Shopee Affiliate vs TikTok Affiliate: Mana yang Cocok untuk Kamu?',
                'category' => 'Tips Affiliate',
                'thumbnail' => 'article-shopee-vs-tiktok.jpg',
                'days' => 11,
                'excerpt' => 'Keduanya sama-sama menjanjikan, tetapi karakter penonton dan cara kerjanya berbeda. Kenali perbedaannya sebelum menentukan fokus.',
                'content' => <<<'TXT'
Di Dunia19Tahun kami mengelola akun di TikTok dan Shopee sekaligus. Dari pengalaman tersebut, kami melihat bahwa kedua platform punya kekuatan masing-masing.

TikTok unggul dalam jangkauan. Algoritma For You Page memungkinkan akun baru sekalipun mendapatkan ribuan penonton jika videonya menarik. Penonton TikTok umumnya datang untuk hiburan, sehingga konten yang menghibur sambil memperkenalkan produk cenderung lebih berhasil.

Shopee unggul dalam niat beli. Orang yang membuka Shopee biasanya memang sedang mencari barang. Video di Shopee tidak perlu terlalu menghibur, tetapi harus menjawab pertanyaan pembeli: ukuran, bahan, cara pakai, dan perbandingan harga.

Dari sisi produksi, TikTok menuntut tren dan kecepatan. Shopee lebih memaafkan konten yang sederhana asalkan informatif dan produknya relevan.

Lalu mana yang dipilih? Jika Anda senang tampil, mengikuti tren, dan ingin membangun audiens, mulailah dari TikTok. Jika Anda lebih nyaman membuat konten review yang lugas dan ingin fokus pada konversi, Shopee bisa menjadi pilihan awal.

Tidak ada salahnya menjalankan keduanya. Satu video yang sama sering kali bisa diunggah di dua platform dengan sedikit penyesuaian caption. Yang terpenting, catat hasilnya agar keputusan berikutnya didasarkan pada data, bukan perasaan.
TXT,
            ],
            [
                'title' => 'Cara Memilih Produk Affiliate yang Laris: Riset Dulu Sebelum Rekam',
                'category' => 'Tips Affiliate',
                'thumbnail' => 'article-riset-produk.jpg',
                'days' => 16,
                'excerpt' => 'Video bagus tidak akan menghasilkan komisi jika produknya salah. Ini checklist riset produk yang kami gunakan setiap minggu.',
                'content' => <<<'TXT'
Salah satu kesalahan paling umum kreator pemula adalah langsung merekam produk apa saja yang terlihat menarik. Padahal riset produk adalah tahap pertama dalam alur kerja kami, sebelum produksi, publikasi, dan evaluasi.

Pertama, pastikan produk sesuai niche akun. Penonton akun fashion pria tidak akan tertarik pada peralatan dapur, sebagus apa pun videonya.

Kedua, periksa reputasi toko. Lihat rating, jumlah ulasan, dan foto dari pembeli. Produk yang sering dikomplain akan merusak kepercayaan penonton terhadap akun Anda.

Ketiga, hitung potensi komisi. Bandingkan persentase komisi dengan harga produk. Produk murah dengan komisi kecil butuh volume penjualan tinggi, sedangkan produk dengan harga menengah sering memberikan hasil yang lebih seimbang.

Keempat, lihat apakah produk mudah didemonstrasikan. Produk yang manfaatnya terlihat dalam beberapa detik — misalnya kaos yang tidak mudah kusut atau casing yang tahan banting — jauh lebih mudah dijual lewat video pendek.

Kelima, perhatikan musim. Menjelang Ramadan, tahun ajaran baru, atau tanggal gajian, kebutuhan pembeli berubah. Siapkan daftar produk musiman sejak jauh hari.

Setiap Senin, tim kami menyusun daftar produk untuk satu minggu ke depan berdasarkan checklist ini. Dengan begitu, saat sesi produksi dimulai, semua orang sudah tahu produk mana yang akan direkam dan apa pesan utamanya.
TXT,
            ],
            [
                'title' => 'Studi Kasus: Menjaga Ritme 50 Konten per Hari di Satu Akun',
                'category' => 'Studi Kasus',
                'thumbnail' => 'article-studi-kasus.jpg',
                'days' => 21,
                'excerpt' => 'Bagaimana akun dengan target 1.500 konten per bulan tetap konsisten tanpa membuat tim kelelahan? Kami membagikan sistem kerjanya.',
                'content' => <<<'TXT'
Akun Semuakitaspil merupakan salah satu akun dengan target produksi tertinggi di Dunia19Tahun, yaitu 1.500 konten per bulan atau sekitar 50 konten per hari. Angka ini terdengar berat, tetapi dapat dicapai dengan sistem yang rapi.

Kuncinya adalah memisahkan tahapan kerja. Riset produk dilakukan sekali di awal minggu. Penulisan hook dilakukan dalam satu sesi khusus. Perekaman dikelompokkan berdasarkan produk, sehingga satu kali menyiapkan properti bisa menghasilkan banyak variasi video.

Kami juga menggunakan template. Struktur video dibuat seragam — hook, demonstrasi, ajakan membeli — sehingga editor tidak perlu memulai dari nol setiap kali mengedit. Variasi diberikan pada hook dan sudut pengambilan gambar.

Penjadwalan juga penting. Konten tidak diunggah sekaligus, melainkan disebar sepanjang hari mengikuti jam aktif penonton. Hal ini menjaga akun tetap muncul di beranda tanpa terlihat seperti spam.

Terakhir, setiap konten dicatat di sistem performa konten. Data views, klik, dan pesanan membantu kami menentukan produk dan hook mana yang perlu diperbanyak, serta mana yang sebaiknya dihentikan.

Pelajaran terbesar dari akun ini: target besar bukan soal bekerja lebih lama, tetapi bekerja dengan alur yang jelas dan penanggung jawab yang tahu persis apa yang harus dicapai setiap harinya.
TXT,
            ],
            [
                'title' => 'Dunia19Tahun Kini Mengelola 10 Akun Affiliate Aktif',
                'category' => 'Berita Agensi',
                'thumbnail' => 'article-10-akun.jpg',
                'days' => 27,
                'excerpt' => 'Portofolio agensi terus bertambah. Kini sepuluh akun di TikTok dan Shopee dikelola oleh sepuluh penanggung jawab yang berbeda.',
                'content' => <<<'TXT'
Dunia19Tahun dengan bangga mengumumkan bahwa jumlah akun affiliate yang kami kelola kini mencapai sepuluh akun aktif. Akun-akun tersebut tersebar di platform TikTok dan Shopee dengan niche yang beragam, mulai dari fashion pria dan wanita, lifestyle, aksesoris, hingga kebutuhan sehari-hari.

Pertumbuhan ini sejalan dengan prinsip yang kami pegang sejak awal: Consistency, Discipline, Responsibility. Setiap akun memiliki satu penanggung jawab yang memegang target bulanan dan melaporkan perkembangannya secara rutin.

Bertambahnya akun juga berarti bertambahnya kesempatan bagi brand. Kini kami dapat menjalankan kampanye produk secara serentak di beberapa akun dengan target audiens yang berbeda-beda.

Ke depan, kami berencana memperkuat produksi Shopee Video dan membuka kelas affiliate untuk kreator pemula. Informasi lengkap mengenai akun yang kami kelola dapat dilihat di halaman Akun Affiliate, sedangkan profil anggota tim tersedia di halaman Tim & Penanggung Jawab.

Terima kasih kepada seluruh anggota tim dan mitra brand yang telah mempercayakan promosinya kepada kami.
TXT,
            ],
            [
                'title' => 'Membaca Data Performa: CTR, Conversion Rate, dan Komisi',
                'category' => 'Tutorial',
                'thumbnail' => 'article-membaca-data.jpg',
                'days' => 33,
                'excerpt' => 'Views tinggi belum tentu menghasilkan komisi. Pelajari tiga angka penting yang kami pantau setiap evaluasi bulanan.',
                'content' => <<<'TXT'
Setiap akhir bulan, tim Dunia19Tahun mengadakan rapat evaluasi performa. Ada tiga angka utama yang selalu kami bahas, karena ketiganya menjelaskan di mana sebuah konten berhasil dan di mana ia gagal.

Yang pertama adalah CTR atau click-through rate, yaitu persentase penonton yang mengklik produk dibanding jumlah views. Rumusnya klik dibagi views dikali seratus persen. CTR rendah biasanya berarti penonton menikmati videonya, tetapi belum tertarik pada produknya. Solusinya bisa berupa demonstrasi manfaat yang lebih jelas atau ajakan membeli yang lebih tegas.

Yang kedua adalah conversion rate, yaitu persentase klik yang berakhir menjadi pesanan. Rumusnya pesanan dibagi klik dikali seratus persen. Jika CTR tinggi tetapi konversi rendah, masalahnya sering ada di halaman produk: harga kurang bersaing, ulasan buruk, atau stok habis.

Yang ketiga adalah komisi dikurangi biaya produksi. Angka ini menunjukkan apakah sebuah konten benar-benar menguntungkan. Konten dengan views jutaan bisa saja merugi jika biaya produksinya besar dan konversinya kecil.

Ketiga angka tersebut dapat dilihat di halaman Performa Konten pada website ini. Dengan membaca data secara rutin, keputusan seperti produk mana yang dilanjutkan atau hook mana yang diperbanyak tidak lagi berdasarkan tebakan.
TXT,
            ],
            [
                'title' => 'Tips Live Streaming Jualan agar Penonton Tidak Cepat Pergi',
                'category' => 'Strategi Konten',
                'thumbnail' => 'article-live.jpg',
                'days' => 40,
                'excerpt' => 'Live streaming bisa sangat efektif untuk menjual, asalkan penonton betah. Simak kebiasaan host yang kami terapkan di setiap sesi.',
                'content' => <<<'TXT'
Live streaming memberi kesempatan untuk berinteraksi langsung dengan calon pembeli. Namun tanpa persiapan, penonton akan datang dan pergi dalam hitungan detik.

Siapkan rundown sebelum mulai. Tentukan urutan produk, kapan voucher dibagikan, dan kapan sesi tanya jawab. Rundown membuat host tidak kehabisan bahan dan live terasa lebih teratur.

Sapa penonton yang baru masuk dengan menyebut namanya. Hal sederhana ini membuat penonton merasa diperhatikan dan cenderung bertahan lebih lama.

Ulangi informasi penting secara berkala. Penonton datang di waktu yang berbeda-beda, sehingga harga, promo, dan cara membeli perlu disampaikan ulang setiap beberapa menit.

Tunjukkan produk dari dekat. Biarkan penonton melihat tekstur kain, ketebalan bahan, atau ukuran sebenarnya. Live adalah kesempatan untuk membuktikan apa yang tidak terlihat di foto.

Bagi tugas antara host dan operator. Host fokus berbicara dan memperagakan produk, sementara operator mengatur etalase, menyematkan produk, dan membalas komentar yang terlewat.

Setelah live selesai, catat jumlah penonton, durasi rata-rata menonton, dan produk yang terjual. Catatan ini menjadi bahan perbaikan untuk sesi berikutnya.
TXT,
            ],
            [
                'title' => 'Kelas Affiliate Pemula Batch Januari Segera Dibuka',
                'category' => 'Berita Agensi',
                'thumbnail' => 'article-kelas.jpg',
                'days' => 0,
                'status' => 'Draft',
                'excerpt' => 'Rencana pembukaan kelas affiliate untuk kreator pemula. Artikel ini masih berupa draft dan belum tampil di website.',
                'content' => <<<'TXT'
Dunia19Tahun berencana membuka Kelas Affiliate Pemula batch Januari. Kelas ini ditujukan bagi siapa saja yang ingin memulai affiliate di TikTok maupun Shopee namun belum memiliki pengalaman.

Materi kelas meliputi pemilihan niche, riset produk, penulisan hook, teknik perekaman sederhana menggunakan ponsel, hingga cara membaca data performa konten.

Jadwal, kuota peserta, dan cara pendaftaran akan diumumkan melalui website dan media sosial kami. Pantau terus halaman Artikel untuk informasi selanjutnya.
TXT,
            ],
        ];

        foreach ($articles as $data) {
            $status = $data['status'] ?? 'Publish';

            Article::updateOrCreate(
                ['slug' => Str::slug($data['title'])],
                [
                    'title' => $data['title'],
                    'category' => $data['category'],
                    'excerpt' => $data['excerpt'],
                    'content' => trim($data['content']),
                    'thumbnail' => 'images/seed/' . $data['thumbnail'],
                    'author' => 'Syahril Sobirin',
                    'status' => $status,
                    'published_at' => $status === 'Publish'
                        ? now()->subDays($data['days'])->setTime(9, 0)
                        : null,
                ]
            );
        }
    }
}
