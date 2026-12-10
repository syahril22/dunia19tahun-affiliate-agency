<?php

namespace Database\Seeders;

use App\Models\Attendance;
use App\Models\Employee;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class AttendanceSeeder extends Seeder
{
    public function run(): void
    {
        $employees = Employee::all();

        // Membuat contoh absensi pada 5 hari kerja terakhir.
        $workDates = [];
        $date = Carbon::today();

        while (count($workDates) < 5) {
            if (!$date->isWeekend()) {
                $workDates[] = $date->copy();
            }

            $date->subDay();
        }

        foreach ($employees as $employee) {
            foreach ($workDates as $index => $date) {
                // Data simulasi: sebagian catatan berstatus izin.
                $isLeave = (($employee->id + $index) % 11 === 0);

                Attendance::updateOrCreate(
                    [
                        'employee_id' => $employee->id,
                        'attendance_date' => $date->toDateString(),
                    ],
                    [
                        'check_in' => $isLeave ? null : '09:00:00',
                        'check_out' => $isLeave ? null : '17:00:00',
                        'status' => $isLeave ? 'Izin' : 'Hadir',
                        'notes' => $isLeave
                            ? 'Data izin simulasi'
                            : 'Data kehadiran simulasi',
                    ]
                );
            }
        }
    }
}
