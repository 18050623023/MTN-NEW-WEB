<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class DownloadController extends Controller
{
    public function audio(Request $request, $id)
    {
        $track = \App\Models\Amalan::find($id);

        if (!$track || !$track->audio_url) {
            return response()->json(['error' => 'Audio not found'], 404);
        }

        // Construct full URL
        $audioUrl = str_starts_with($track->audio_url, 'http')
            ? $track->audio_url
            : 'https://majelistasbihnusantara.com' . $track->audio_url;

        $filename = $track->slug . '.mp3';

        // Stream download (tidak load ke memory)
        return response()->streamDownload(function () use ($audioUrl) {
            $stream = fopen($audioUrl, 'r');
            if ($stream) {
                fpassthru($stream);
                fclose($stream);
            }
        }, $filename, [
            'Content-Type' => 'audio/mpeg',
        ]);
    }
}
