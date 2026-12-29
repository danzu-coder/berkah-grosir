<?php

return [
    // Batas diskon kasir (persen dari subtotal). Admin tidak dibatasi.
    'diskon_maks_kasir' => (int) env('DISKON_MAKS_KASIR', 5),
];
