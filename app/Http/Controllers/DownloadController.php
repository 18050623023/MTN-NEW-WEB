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

        try {
            // Download to temp file (longer timeout for large files)
            $tempFile = tempnam(sys_get_temp_dir(), 'audio_');
            Http::timeout(180)->maxBodySize(1024 * 1024 * 20)->sink($tempFile)->get($audioUrl);

            if (!file_exists($tempFile) || filesize($tempFile) === 0) {
                @unlink($tempFile);
                return response()->json(['error' => 'Failed to download audio'], 500);
            }

            // Serve file and delete after
            return response()->download($tempFile, $filename, [
                'Content-Type' => 'audio/mpeg',
            ])->deleteFileAfterSend(true);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Download failed: ' . $e->getMessage()], 500);
        }
    }
}
