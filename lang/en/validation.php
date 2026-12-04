<?php

// Validation error messages in English (used when the language is set to English).
// :Attribute is replaced with the field name, e.g. "Email is required."

return [
    'required' => ':Attribute is required.',
    'email' => ':Attribute must be a valid email address.',
    'unique' => ':Attribute has already been taken.',
    'integer' => ':Attribute must be a whole number.',
    'between' => [
        'numeric' => ':Attribute must be between :min and :max.',
    ],
    'max' => [
        'string' => ':Attribute may not be longer than :max characters.',
    ],
    'in' => 'The selected :attribute is invalid.',
    'date_format' => ':Attribute must use the hour:minute format, e.g. 08:00.',
    'after' => ':Attribute must be later than :date.',

    // Field names shown in the error messages
    'attributes' => [
        'email' => 'email',
        'password' => 'password',
        'nim' => 'student ID',
        'nama' => 'name',
        'jurusan' => 'major',
        'semester' => 'semester',
        'kode_mk' => 'course code',
        'mata_kuliah' => 'course',
        'sks' => 'credits',
        'dosen' => 'lecturer',
        'hari' => 'day',
        'jam_mulai' => 'start time',
        'jam_selesai' => 'end time',
        'ruang' => 'room',
    ],
];
