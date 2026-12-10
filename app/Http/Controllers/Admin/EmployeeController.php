<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Support\ImageUpload;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(Request $request)
    {
        $employees = Employee::query()
            ->withCount('affiliateAccounts')
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('name', 'like', '%' . $request->q . '%')
                        ->orWhere('position', 'like', '%' . $request->q . '%');
                });
            })
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.employees.index', [
            'employees' => $employees,
            'statuses' => Employee::STATUSES,
        ]);
    }

    public function create()
    {
        return view('admin.employees.form', [
            'employee' => new Employee(['status' => 'Aktif', 'position' => 'Affiliate Content Creator', 'joined_at' => now()]),
            'statuses' => Employee::STATUSES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);

        if ($request->hasFile('photo')) {
            $data['photo'] = ImageUpload::store($request->file('photo'), 'employees');
        }

        Employee::create($data);

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Data anggota tim berhasil ditambahkan.');
    }

    public function edit(Employee $employee)
    {
        return view('admin.employees.form', [
            'employee' => $employee,
            'statuses' => Employee::STATUSES,
        ]);
    }

    public function update(Request $request, Employee $employee)
    {
        $data = $this->validated($request, $employee);

        if ($request->hasFile('photo')) {
            ImageUpload::delete($employee->photo);
            $data['photo'] = ImageUpload::store($request->file('photo'), 'employees');
        } elseif ($request->boolean('remove_image')) {
            ImageUpload::delete($employee->photo);
            $data['photo'] = null;
        }

        $employee->update($data);

        // Sinkronkan nama penanggung jawab pada akun affiliate.
        $employee->affiliateAccounts()->update(['responsible_person' => $employee->name]);

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Data anggota tim berhasil diperbarui.');
    }

    public function destroy(Employee $employee)
    {
        if ($employee->affiliateAccounts()->exists()) {
            return back()->with(
                'error',
                'Anggota tim ini masih menjadi penanggung jawab akun affiliate. Pindahkan akunnya terlebih dahulu.'
            );
        }

        ImageUpload::delete($employee->photo);
        $employee->delete();

        return redirect()
            ->route('admin.employees.index')
            ->with('success', 'Data anggota tim berhasil dihapus.');
    }

    private function validated(Request $request, ?Employee $employee = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'position' => ['required', 'string', 'max:100'],
            'email' => ['nullable', 'email', 'max:150', Rule::unique('employees', 'email')->ignore($employee?->id)],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'joined_at' => ['nullable', 'date', 'before_or_equal:today'],
            'status' => ['required', Rule::in(Employee::STATUSES)],
            'notes' => ['nullable', 'string', 'max:1000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, + atau -.',
        ]);

        unset($data['photo']);

        return $data;
    }
}
