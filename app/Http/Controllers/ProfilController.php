<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Profil untuk admin dan pelanggan (satu controller, dibedakan oleh peran). */
class ProfilController extends Controller
{
    public function edit(Request $request): View
    {
        return view($request->user()->role.'.profil', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $rules = [
            'email' => [$user->isAdmin() ? 'required' : 'nullable', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        ];

        // Nama, no. pelanggan, dan alamat pelanggan hanya boleh diubah oleh admin.
        if ($user->isAdmin()) {
            $rules['name'] = ['required', 'string', 'max:255'];
        } else {
            $rules['no_hp'] = ['required', 'string', 'max:20'];
        }

        $user->update($request->validate($rules));

        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function password(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('password', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $request->user()->update(['password' => $data['password']]);

        return back()->with('success', 'Kata sandi berhasil diubah.');
    }
}
