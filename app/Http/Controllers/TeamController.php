<?php

namespace App\Http\Controllers;

use App\Models\AffiliateAccount;
use App\Models\Attendance;
use App\Models\Employee;

class TeamController extends Controller
{
    public function index()
    {
        $employees = Employee::query()
            ->withCount(['affiliateAccounts', 'attendances'])
            ->orderByRaw("CASE WHEN position = 'Agency Owner' THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get();

        $totalEmployees = $employees->count();
        $activeEmployees = $employees->where('status', 'Aktif')->count();
        $totalAccounts = AffiliateAccount::count();
        $totalAttendanceRecords = Attendance::count();

        return view('pages.team.index', compact(
            'employees',
            'totalEmployees',
            'activeEmployees',
            'totalAccounts',
            'totalAttendanceRecords'
        ));
    }

    public function show(Employee $employee)
    {
        $employee->load('affiliateAccounts');

        $attendances = $employee->attendances()
            ->orderByDesc('attendance_date')
            ->take(10)
            ->get();

        return view('pages.team.show', compact('employee', 'attendances'));
    }
}
