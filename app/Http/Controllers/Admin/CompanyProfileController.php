<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CompanyProfile;
use App\Support\ImageUpload;
use Illuminate\Http\Request;

/**
 * CRUD Profil Perusahaan.
 * Profil perusahaan hanya memiliki satu data, sehingga:
 * - Read   : halaman ringkasan profil
 * - Create : form tambah jika profil belum ada
 * - Update : form ubah profil
 * - Delete : menghapus profil (lalu dapat dibuat ulang)
 */
class CompanyProfileController extends Controller
{
    public function show()
    {
        $profile = CompanyProfile::current();

        return view('admin.company-profile.show', compact('profile'));
    }

    public function create()
    {
        if (CompanyProfile::current()) {
            return redirect()->route('admin.company-profile.edit');
        }

        return view('admin.company-profile.form', ['profile' => new CompanyProfile()]);
    }

    public function store(Request $request)
    {
        if (CompanyProfile::current()) {
            return redirect()->route('admin.company-profile.edit');
        }

        $data = $this->validated($request);

        if ($request->hasFile('logo')) {
            $data['logo'] = ImageUpload::store($request->file('logo'), 'company');
        }

        CompanyProfile::create($data);

        return redirect()
            ->route('admin.company-profile.show')
            ->with('success', 'Profil perusahaan berhasil dibuat.');
    }

    public function edit()
    {
        $profile = CompanyProfile::current();

        if (! $profile) {
            return redirect()->route('admin.company-profile.create');
        }

        return view('admin.company-profile.form', compact('profile'));
    }

    public function update(Request $request)
    {
        $profile = CompanyProfile::current();

        if (! $profile) {
            return redirect()->route('admin.company-profile.create');
        }

        $data = $this->validated($request);

        if ($request->hasFile('logo')) {
            ImageUpload::delete($profile->logo);
            $data['logo'] = ImageUpload::store($request->file('logo'), 'company');
        } elseif ($request->boolean('remove_image')) {
            ImageUpload::delete($profile->logo);
            $data['logo'] = null;
        }

        $profile->update($data);

        return redirect()
            ->route('admin.company-profile.show')
            ->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    public function destroy()
    {
        $profile = CompanyProfile::current();

        if ($profile) {
            ImageUpload::delete($profile->logo);
            $profile->delete();
        }

        return redirect()
            ->route('admin.company-profile.show')
            ->with('success', 'Profil perusahaan berhasil dihapus. Silakan buat profil baru.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'company_name' => ['required', 'string', 'min:3', 'max:100'],
            'tagline' => ['nullable', 'string', 'max:150'],
            'about' => ['required', 'string', 'min:30'],
            'vision' => ['required', 'string', 'min:10'],
            'mission' => ['required', 'string', 'min:10'],
            'owner_name' => ['nullable', 'string', 'max:100'],
            'founded_year' => ['nullable', 'integer', 'min:2000', 'max:' . date('Y')],
            'email' => ['nullable', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
            'address' => ['nullable', 'string', 'max:255'],
            'instagram' => ['nullable', 'string', 'max:100'],
            'tiktok' => ['nullable', 'string', 'max:100'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'phone.regex' => 'Nomor telepon hanya boleh berisi angka, spasi, + atau -.',
        ]);

        unset($data['logo']);

        return $data;
    }
}
