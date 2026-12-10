<?php

namespace Database\Seeders;

use App\Models\AffiliateAccount;
use App\Models\Employee;
use Illuminate\Database\Seeder;

class EmployeeSeeder extends Seeder
{
    public function run(): void
    {
        $employees = [
            ['name' => 'Syahril Sobirin', 'position' => 'Agency Owner'],
            ['name' => 'Hafidz', 'position' => 'Affiliate Content Creator'],
            ['name' => 'Ifara Putri', 'position' => 'Affiliate Content Creator'],
            ['name' => 'Tyo Saputra', 'position' => 'Affiliate Content Creator'],
            ['name' => 'Mario', 'position' => 'Affiliate Content Creator'],
            ['name' => 'Nadia Putri', 'position' => 'Affiliate Content Creator'],
            ['name' => 'Angga Wijaya', 'position' => 'Affiliate Content Creator'],
            ['name' => 'Melani Aditama', 'position' => 'Affiliate Content Creator'],
            ['name' => 'Asep Badrudin', 'position' => 'Affiliate Content Creator'],
            ['name' => 'Siti Maryam', 'position' => 'Affiliate Content Creator'],
        ];

        foreach ($employees as $data) {
            Employee::updateOrCreate(
                ['name' => $data['name']],
                [
                    'position' => $data['position'],
                    'joined_at' => $data['name'] === 'Syahril Sobirin'
                        ? '2024-01-01'
                        : '2025-01-01',
                    'status' => 'Aktif',
                ]
            );
        }

        $accounts = AffiliateAccount::all();

        foreach ($accounts as $account) {
            $employee = Employee::where(
                'name',
                trim($account->responsible_person)
            )->first();

            if ($employee) {
                $account->employee_id = $employee->id;
                $account->save();
            }
        }
    }
}


