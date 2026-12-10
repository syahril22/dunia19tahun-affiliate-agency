<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateAccount;
use App\Models\Employee;
use App\Support\ImageUpload;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AffiliateAccountController extends Controller
{
    public function index(Request $request)
    {
        $accounts = AffiliateAccount::query()
            ->with('employee')
            ->when($request->filled('q'), function ($query) use ($request) {
                $query->where(function ($q) use ($request) {
                    $q->where('account_name', 'like', '%' . $request->q . '%')
                        ->orWhere('username', 'like', '%' . $request->q . '%')
                        ->orWhere('responsible_person', 'like', '%' . $request->q . '%');
                });
            })
            ->when($request->filled('platform'), fn ($q) => $q->where('platform', $request->platform))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->orderBy('account_name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.affiliate-accounts.index', [
            'accounts' => $accounts,
            'platforms' => AffiliateAccount::PLATFORMS,
            'statuses' => AffiliateAccount::STATUSES,
        ]);
    }

    public function create()
    {
        return view('admin.affiliate-accounts.form', [
            'account' => new AffiliateAccount(['status' => 'Aktif', 'platform' => 'TikTok']),
            'employees' => Employee::orderBy('name')->get(),
            'platforms' => AffiliateAccount::PLATFORMS,
            'statuses' => AffiliateAccount::STATUSES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['profile_image'] = ImageUpload::store($request->file('profile_image'), 'affiliate-accounts');

        AffiliateAccount::create($data);

        return redirect()
            ->route('admin.affiliate-accounts.index')
            ->with('success', 'Akun affiliate berhasil ditambahkan.');
    }

    public function edit(AffiliateAccount $affiliateAccount)
    {
        return view('admin.affiliate-accounts.form', [
            'account' => $affiliateAccount,
            'employees' => Employee::orderBy('name')->get(),
            'platforms' => AffiliateAccount::PLATFORMS,
            'statuses' => AffiliateAccount::STATUSES,
        ]);
    }

    public function update(Request $request, AffiliateAccount $affiliateAccount)
    {
        $data = $this->validated($request, $affiliateAccount);

        if ($request->hasFile('profile_image')) {
            ImageUpload::delete($affiliateAccount->profile_image);
            $data['profile_image'] = ImageUpload::store($request->file('profile_image'), 'affiliate-accounts');
        }

        $affiliateAccount->update($data);

        return redirect()
            ->route('admin.affiliate-accounts.index')
            ->with('success', 'Akun affiliate berhasil diperbarui.');
    }

    public function destroy(AffiliateAccount $affiliateAccount)
    {
        ImageUpload::delete($affiliateAccount->profile_image);
        $affiliateAccount->delete();

        return redirect()
            ->route('admin.affiliate-accounts.index')
            ->with('success', 'Akun affiliate berhasil dihapus.');
    }

    private function validated(Request $request, ?AffiliateAccount $account = null): array
    {
        $data = $request->validate([
            'account_name' => ['required', 'string', 'min:3', 'max:100'],
            'username' => [
                'required', 'string', 'max:100', 'regex:/^@[A-Za-z0-9._]+$/',
                Rule::unique('affiliate_accounts', 'username')->ignore($account?->id),
            ],
            'platform' => ['required', Rule::in(AffiliateAccount::PLATFORMS)],
            'niche' => ['required', 'string', 'max:100'],
            'target_audience' => ['required', 'string', 'max:150'],
            'employee_id' => ['required', 'exists:employees,id'],
            'monthly_target' => ['required', 'integer', 'min:0', 'max:100000'],
            'status' => ['required', Rule::in(AffiliateAccount::STATUSES)],
            'description' => ['required', 'string', 'min:10', 'max:1000'],
            'profile_image' => [$account ? 'nullable' : 'required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'username.regex' => 'Username harus diawali @ dan hanya berisi huruf, angka, titik, atau garis bawah.',
        ]);

        unset($data['profile_image']);

        // Kolom responsible_person tetap diisi agar halaman lama (UTS) tetap berjalan.
        $data['responsible_person'] = Employee::find($data['employee_id'])->name;

        return $data;
    }
}
