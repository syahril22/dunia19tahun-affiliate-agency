<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            UserSeeder::class,
            CompanyProfileSeeder::class,
            AffiliateAccountSeeder::class,
            EmployeeSeeder::class,
            AttendanceSeeder::class,
            ContentPerformanceSeeder::class,
            ServiceSeeder::class,
            ArticleSeeder::class,
            GallerySeeder::class,
        ]);
    }
}
