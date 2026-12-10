<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * Pengaturan akun admin yang sedang login (nama, email, password).
 */
class AccountController extends Controller
{
    public function edit(Request $request)
    {
        $user = User::findOrFail($request->session()->get('admin_id'));

        return view('admin.account.edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = User::findOrFail($request->session()->get('admin_id'));

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user->id)],
            'current_password' => ['nullable', 'required_with:new_password', 'string'],
            'new_password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        if (! empty($data['new_password'])) {
            if (! Hash::check($data['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.'])->withInput();
            }

            $user->password = Hash::make($data['new_password']);
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->save();

        $request->session()->put([
            'admin_name' => $user->name,
            'admin_email' => $user->email,
        ]);

        return redirect()
            ->route('admin.account.edit')
            ->with('success', 'Akun admin berhasil diperbarui.');
    }
}
