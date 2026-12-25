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

        // Fetch remote file
        $response = Http::timeout(60)->get($track->audio_url);

        if (!$response->successful()) {
            return response()->json(['error' => 'Failed to fetch audio'], 500);
        }

        $filename = $track->slug . '.mp3';

        return response($response->body(), 200)
            ->header('Content-Type', 'audio/mpeg')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}
