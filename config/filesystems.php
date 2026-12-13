<?php

/*
| Disk "uploads" menyimpan file langsung di folder public/uploads,
| sehingga tidak perlu "storage:link" (symlink sering tidak bisa di
| shared hosting). Disk bawaan lain (local, public, s3) tetap tersedia.
*/

return [

    'disks' => [

        'uploads' => [
            'driver' => 'local',
            'root' => public_path('uploads'),
            'url' => rtrim(env('APP_URL', 'http://localhost'), '/').'/uploads',
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

    ],

];
