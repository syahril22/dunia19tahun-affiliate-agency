<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    public function run(): void
    {
        CompanyProfile::query()->delete();

        CompanyProfile::create([
            'company_name' => 'Dunia19Tahun',
            'tagline' => 'Consistency. Discipline. Responsibility',
            'about' => "Dunia19Tahun adalah agensi affiliate yang mengelola akun-akun kreator di TikTok dan Shopee. Kami menangani seluruh proses — mulai dari riset produk, produksi video, publikasi, live streaming, hingga evaluasi performa — sehingga setiap akun bergerak dengan target yang jelas.\n\nSetiap akun memiliki penanggung jawab dari tim kami. Dengan pembagian tugas yang rapi dan evaluasi berbasis data, kami membantu brand menjangkau calon pembeli yang tepat dan membantu kreator tumbuh secara konsisten.",
            'vision' => 'Menjadi agensi affiliate yang terorganisir, produktif, dan dipercaya brand maupun kreator dengan menjadikan data sebagai dasar setiap keputusan.',
            'mission' => "Mengelola akun dan tanggung jawab tim secara jelas dan terukur.\nMendorong produksi konten yang konsisten setiap hari.\nMemantau target serta mengevaluasi performa akun secara berkala.\nMenggunakan data sebagai dasar pengambilan keputusan.\nMembuka kesempatan belajar affiliate bagi kreator pemula.",
            'owner_name' => 'Syahril Sobirin',
            'founded_year' => 2024,
            'email' => 'halo@dunia19tahun.com',
            'phone' => '0812-1919-2024',
            'address' => 'Pamulang, Tangerang Selatan, Banten',
            'instagram' => '@dunia19tahun',
            'tiktok' => '@dunia19tahun',
            'logo' => null,
        ]);
    }
}
