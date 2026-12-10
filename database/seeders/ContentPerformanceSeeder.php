<?php

namespace Database\Seeders;

use App\Models\AffiliateAccount;
use App\Models\ContentPerformance;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class ContentPerformanceSeeder extends Seeder
{
    public function run(): void
    {
        $accounts = AffiliateAccount::orderBy('id')->get();

        if ($accounts->isEmpty()) {
            $this->command?->warn(
                'Belum ada akun affiliate. Isi akun terlebih dahulu.'
            );

            return;
        }

        $samples = [
            [
                'product_name' => 'Kaos Basic Pria',
                'hook' => 'Kaos basic murah yang nyaman dipakai setiap hari',
                'views' => 12500,
                'clicks' => 460,
                'orders' => 24,
                'revenue' => 2400000,
                'commission' => 240000,
                'production_cost' => 15000,
                'production_minutes' => 20,
            ],
            [
                'product_name' => 'Celana Casual Pria',
                'hook' => 'Celana simpel untuk outfit sehari-hari',
                'views' => 8300,
                'clicks' => 210,
                'orders' => 8,
                'revenue' => 960000,
                'commission' => 96000,
                'production_cost' => 12000,
                'production_minutes' => 15,
            ],
        ];

        foreach ($accounts as $account) {
            foreach ($samples as $index => $sample) {
                $number = $index + 1;

                ContentPerformance::updateOrCreate(
                    [
                        'affiliate_account_id' => $account->id,
                        'content_code' => sprintf(
                            'ACC%03d-VID%02d',
                            $account->id,
                            $number
                        ),
                    ],
                    [
                        'product_name' => $sample['product_name'],
                        'hook' => $sample['hook'],
                        'video_url' => null,
                        'published_at' => Carbon::now()
                            ->subDays($number)
                            ->setTime(10 + $number, 0),

                        'views' => $sample['views'],
                        'clicks' => $sample['clicks'],
                        'orders' => $sample['orders'],

                        'revenue' => $sample['revenue'],
                        'commission' => $sample['commission'],
                        'production_cost' => $sample['production_cost'],
                        'production_minutes' => $sample['production_minutes'],

                        'status' => 'Dipublikasikan',
                        'notes' => 'DATA SIMULASI — bukan data performa aktual.',
                    ]
                );
            }
        }

        $this->command?->info(
            'Data simulasi performa konten berhasil diproses.'
        );
    }
}

