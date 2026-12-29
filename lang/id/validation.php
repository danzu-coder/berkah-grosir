<?php

return [
    'required' => ':Attribute wajib diisi.',
    'required_if' => ':Attribute wajib diisi.',
    'required_with' => ':Attribute wajib diisi.',
    'integer' => ':Attribute harus berupa angka bulat.',
    'string' => ':Attribute harus berupa teks.',
    'array' => ':Attribute harus berupa daftar.',
    'unique' => ':Attribute sudah dipakai.',
    'exists' => ':Attribute tidak ditemukan.',
    'in' => ':Attribute tidak valid.',
    'email' => ':Attribute harus berupa email yang valid.',
    'alpha_dash' => ':Attribute hanya boleh huruf, angka, strip, dan garis bawah.',
    'date' => ':Attribute harus berupa tanggal.',
    'after_or_equal' => ':Attribute tidak boleh sebelum hari ini.',
    'uuid' => ':Attribute tidak valid, muat ulang halaman.',
    'min' => ['numeric' => ':Attribute minimal :min.', 'string' => ':Attribute minimal :min karakter.', 'array' => ':Attribute minimal :min data.'],
    'max' => ['numeric' => ':Attribute maksimal :max.', 'string' => ':Attribute maksimal :max karakter.', 'array' => ':Attribute maksimal :max data.'],
    'attributes' => ['items.*.qty' => 'qty', 'items.*.product_id' => 'komoditas', 'items.*.unit' => 'satuan', 'customer_id' => 'pelanggan', 'tanggal_jatuh_tempo' => 'jatuh tempo'],
];
