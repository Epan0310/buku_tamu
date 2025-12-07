<?php

return [
    'required' => ':attribute wajib diisi.',
    'email'    => ':attribute harus berupa alamat email yang valid.',
    'min'      => [
        'string' => ':attribute minimal harus :min karakter.',
        'file'   => ':attribute minimal ukuran :min kilobytes.',
    ],
    'max'      => [
        'string' => ':attribute maksimal :max karakter.',
        'file'   => ':attribute maksimal ukuran :max kilobytes.',
    ],
    'image'    => ':attribute harus berupa file gambar.',
    'mimes'    => ':attribute harus berupa file bertipe: :values.',
    'unique'   => ':attribute sudah terdaftar, coba yang lain.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',

    // --- GANTI NAMA KOLOM BIAR GAK KAKU ---
    'attributes' => [
        'nama_user'     => 'Nama Lengkap',
        'ucapan_user'   => 'Isi Pesan',
        'foto_user'     => 'Foto Selfie',
        'email'         => 'Alamat Email',
        'password'      => 'Kata Sandi',
        'password_lama' => 'Kata Sandi Lama',
        'password_baru' => 'Kata Sandi Baru',
    ],
];