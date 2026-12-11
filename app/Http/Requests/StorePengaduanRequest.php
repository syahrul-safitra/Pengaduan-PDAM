<?php

namespace App\Http\Requests;

use App\Models\Pengaduan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePengaduanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isPelanggan() ?? false;
    }

    public function rules(): array
    {
        return [
            'kategori' => ['required', Rule::in(array_keys(Pengaduan::KATEGORI))],
            'judul' => ['required', 'string', 'max:100'],
            'deskripsi' => ['required', 'string', 'min:5', 'max:2000'],
            'lokasi' => ['required', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
            'pernyataan' => ['accepted'],
        ];
    }
}
