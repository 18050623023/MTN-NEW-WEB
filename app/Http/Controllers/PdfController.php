<?php

namespace App\Http\Controllers;

use App\Models\Amalan;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Menyajikan PDF amalan dari alamat web ini sendiri (/baca-pdf/doa-arofah).
 *
 * Pembaca PDF di HP menggambar isi PDF langsung di halaman, dan browser hanya
 * mengizinkan itu bila filenya satu alamat dengan web. PDF dari web lama
 * diambil sekali, disimpan di storage/app/pdf-lama, lalu dipakai terus.
 */
class PdfController extends Controller
{
    public function __invoke(Request $request, string $slug)
    {
        $amalan = Amalan::query()->published()->where('slug', $slug)->first();

        abort_unless($amalan?->hasPdf(), 404);

        $path = filled($amalan->pdf_file)
            ? $this->resolveLocalPdf($amalan)
            : null;

        if (! $path && filled($amalan->pdf_url)) {
            $path = $this->download(Amalan::legacyUrl($amalan->pdf_url));
        }

        abort_unless($path && is_file($path), 404);

        // Tombol "Unduh": kirim sebagai file PDF biasa.
        if ($request->boolean('unduh')) {
            return response()->download($path, $amalan->pdfDownloadFilename(), ['Content-Type' => 'application/pdf']);
        }

        // Untuk pembaca di halaman, sengaja tidak memakai tipe application/pdf:
        // pengelola unduhan seperti IDM mencegatnya sehingga bacaan gagal tampil.
        $response = response()->file($path, ['Content-Type' => 'application/x-mtn-bacaan']);

        // Alamatnya memuat penanda versi (?v=), jadi aman disimpan lama di HP.
        $response->headers->set('Cache-Control', 'private, max-age=2592000');

        return $response;
    }

    protected function resolveLocalPdf(Amalan $amalan): ?string
    {
        $disk = Storage::disk('uploads');
        $path = $disk->path($amalan->pdf_file);

        if (is_file($path)) {
            return $path;
        }

        // File bawaan seeder (mis. database/data/jausyan-kabir.pdf) ikut di git,
        // sedangkan public/uploads/* di-gitignore sehingga tidak ikut deploy.
        $bundled = database_path('data/'.basename($amalan->pdf_file));

        if (is_file($bundled)) {
            try {
                $disk->put($amalan->pdf_file, File::get($bundled));
            } catch (\Throwable) {
                // Jika folder uploads tidak bisa ditulis, sajikan langsung dari database/data.
            }

            return is_file($path) ? $path : $bundled;
        }

        return null;
    }

    protected function download(string $url): string
    {
        // Link "bagikan" Google Drive menuju halaman pratinjau, bukan filenya.
        if (preg_match('~drive\.google\.com/(?:file/d/|open\?id=)([\w-]+)~', $url, $m)) {
            $url = 'https://drive.google.com/uc?export=download&id='.$m[1];
        }

        $path = storage_path('app/pdf-lama/'.sha1($url).'.pdf');

        if (is_file($path)) {
            return $path;
        }

        try {
            $response = Http::connectTimeout(10)->timeout(60)->get($url);
        } catch (ConnectionException) {
            abort(502);
        }

        $body = $response->body();

        abort_unless($response->successful() && str_contains(substr($body, 0, 1024), '%PDF-'), 502);

        // Tulis ke file sementara dulu, supaya file setengah jadi tidak pernah tersaji.
        File::ensureDirectoryExists(dirname($path));
        $temp = $path.'.'.Str::random(8);
        File::put($temp, $body);
        File::move($temp, $path);

        return $path;
    }
}
