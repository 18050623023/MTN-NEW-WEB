<?php
require __DIR__.'/vendor/autoload.php';

$url = 'https://new.majelistasbihnusantara.com/baca-pdf/wirid-asmaul-husna?v=6f53347d';
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_RANGE, '0-1023');
curl_setopt($ch, CURLOPT_HEADER, true);
$out = curl_exec($ch);
$info = curl_getinfo($ch);
curl_close($ch);

print("status: ".$info['http_code']."\n");
print("size: ".$info['size_download']."\n");
print("type: ".$info['content_type']."\n");
print(substr($out, 0, 1200)."\n");
