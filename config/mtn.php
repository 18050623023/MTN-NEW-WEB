<?php

return [

    /*
    | Alamat web lama (WordPress). File PDF & MP3 lama disimpan sebagai
    | path "/wp-content/uploads/...". Selama file lama belum dipindah,
    | file diambil dari alamat ini.
    */
    'legacy_media_url' => rtrim((string) env('LEGACY_MEDIA_URL', 'https://majelistasbihnusantara.com'), '/'),

    /*
    | Kunci untuk halaman /install?key=... (migrasi database di hosting
    | tanpa terminal). Kosongkan setelah selesai install.
    */
    'install_key' => env('INSTALL_KEY'),

    'admin' => [
        'name' => env('ADMIN_NAME', 'Admin MTN'),
        'email' => env('ADMIN_EMAIL', 'admin@majelistasbihnusantara.com'),
        'password' => env('ADMIN_PASSWORD', 'GantiPassword123'),
    ],

];
