<?php

/*
| Menaikkan batas upload sementara Livewire (dipakai Filament) menjadi
| 64 MB agar file MP3 tembang bisa diunggah dari dashboard admin.
| Batas upload PHP di server (upload_max_filesize & post_max_size)
| juga harus minimal sebesar ini.
*/

return [

    'temporary_file_upload' => [
        'disk' => null,
        'rules' => ['required', 'file', 'max:65536'],
        'directory' => null,
        'middleware' => null,
        'preview_mimes' => [
            'png', 'gif', 'bmp', 'svg', 'wav', 'mp4',
            'mov', 'avi', 'wmv', 'mp3', 'm4a',
            'jpg', 'jpeg', 'mpga', 'webp', 'wma',
        ],
        'max_upload_time' => 15,
        'cleanup' => true,
    ],

];
