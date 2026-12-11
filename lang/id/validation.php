<?php

/*
| Pesan validasi Bahasa Indonesia (hanya aturan yang dipakai di aplikasi ini).
*/

return [
    'accepted' => ':Attribute wajib dicentang.',
    'after_or_equal' => ':Attribute harus tanggal setelah atau sama dengan :date.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'current_password' => 'Kata sandi lama salah.',
    'date' => ':Attribute bukan tanggal yang valid.',
    'email' => ':Attribute harus berupa alamat email yang valid.',
    'exists' => ':Attribute yang dipilih tidak valid.',
    'image' => ':Attribute harus berupa gambar.',
    'in' => ':Attribute yang dipilih tidak valid.',
    'max' => [
        'file' => ':Attribute maksimal :max kilobyte.',
        'string' => ':Attribute maksimal :max karakter.',
    ],
    'mimes' => ':Attribute harus berupa file: :values.',
    'min' => [
        'string' => ':Attribute minimal :min karakter.',
    ],
    'regex' => 'Format :attribute tidak valid.',
    'required' => ':Attribute wajib diisi.',
    'required_with' => ':Attribute wajib diisi.',
    'string' => ':Attribute harus berupa teks.',
    'unique' => ':Attribute sudah digunakan.',
    'uploaded' => ':Attribute gagal diunggah.',

    'custom' => [],

    'attributes' => [
        'login' => 'no. pelanggan / email',
        'password' => 'kata sandi',
        'current_password' => 'kata sandi lama',
        'name' => 'nama',
        'no_pelanggan' => 'no. pelanggan',
        'no_hp' => 'no. HP',
        'alamat' => 'alamat',
        'kategori' => 'jenis pengaduan',
        'judul' => 'judul',
        'deskripsi' => 'uraian',
        'lokasi' => 'lokasi',
        'foto' => 'foto',
        'pernyataan' => 'pernyataan',
        'status' => 'status',
        'catatan' => 'catatan',
        'dari' => 'tanggal awal',
        'sampai' => 'tanggal akhir',
    ],
];
