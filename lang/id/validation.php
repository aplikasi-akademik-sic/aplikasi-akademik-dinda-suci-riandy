<?php

// Pesan error validasi dalam Bahasa Indonesia.
// :Attribute akan diganti dengan nama field, misalnya "Email wajib diisi."

return [
    'required' => ':Attribute wajib diisi.',
    'email' => ':Attribute harus berupa alamat email yang valid.',
    'unique' => ':Attribute sudah digunakan.',
    'integer' => ':Attribute harus berupa angka.',
    'between' => [
        'numeric' => ':Attribute harus antara :min sampai :max.',
    ],
    'max' => [
        'string' => ':Attribute maksimal :max karakter.',
    ],
    'in' => ':Attribute yang dipilih tidak valid.',
    'date_format' => ':Attribute harus berformat jam:menit, misalnya 08:00.',
    'after' => ':Attribute harus lebih besar dari :date.',

    // Nama field yang ditampilkan di pesan error
    'attributes' => [
        'email' => 'email',
        'password' => 'password',
        'nim' => 'NIM',
        'nama' => 'nama',
        'jurusan' => 'jurusan',
        'semester' => 'semester',
        'kode_mk' => 'kode mata kuliah',
        'mata_kuliah' => 'mata kuliah',
        'sks' => 'SKS',
        'dosen' => 'dosen',
        'hari' => 'hari',
        'jam_mulai' => 'jam mulai',
        'jam_selesai' => 'jam selesai',
        'ruang' => 'ruang',
    ],
];
