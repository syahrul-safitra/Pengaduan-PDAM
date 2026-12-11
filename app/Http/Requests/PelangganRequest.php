<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Validasi tambah & edit data pelanggan oleh admin. */
class PelangganRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $id = $this->route('pelanggan')?->id;

        return [
            'no_pelanggan' => ['required', 'string', 'max:20', 'regex:/^[A-Za-z0-9\-]+$/', Rule::unique('users')->ignore($id)],
            'name' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users')->ignore($id)],
            'alamat' => ['required', 'string', 'max:500'],
            'password' => [$id ? 'nullable' : 'required', 'string', 'min:8'],
        ];
    }

    /** Data siap simpan (kata sandi kosong saat edit = tidak diubah). */
    public function dataPelanggan(): array
    {
        $data = $this->safe()->except('password');
        $data['no_pelanggan'] = strtoupper($data['no_pelanggan']);
        $data['is_active'] = $this->boolean('aktif');

        if ($this->filled('password')) {
            $data['password'] = $this->input('password');
        }

        return $data;
    }
}
