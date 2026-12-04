<?php

// Pesen kasalahan validasi dina basa Sunda (dipaké lamun basa dipilih Basa Sunda).
// :Attribute bakal diganti ku nami kolom, contona "Email kedah dieusian."

return [
    'required' => ':Attribute kedah dieusian.',
    'email' => ':Attribute kedah alamat email anu valid.',
    'unique' => ':Attribute parantos dianggo.',
    'integer' => ':Attribute kedah angka.',
    'between' => [
        'numeric' => ':Attribute kedah antawis :min dugi ka :max.',
    ],
    'max' => [
        'string' => ':Attribute maksimal :max karakter.',
    ],
    'in' => ':Attribute anu dipilih teu valid.',
    'date_format' => ':Attribute kedah format jam:menit, contona 08:00.',
    'after' => ':Attribute kedah langkung ageung tibatan :date.',

    // Nami kolom anu ditémbongkeun dina pesen kasalahan
    'attributes' => [
        'email' => 'email',
        'password' => 'password',
        'nim' => 'NIM',
        'nama' => 'nami',
        'jurusan' => 'jurusan',
        'semester' => 'semester',
        'kode_mk' => 'kode mata kuliah',
        'mata_kuliah' => 'mata kuliah',
        'sks' => 'SKS',
        'dosen' => 'dosen',
        'hari' => 'dinten',
        'jam_mulai' => 'jam mimiti',
        'jam_selesai' => 'jam réngsé',
        'ruang' => 'rohangan',
    ],
];
