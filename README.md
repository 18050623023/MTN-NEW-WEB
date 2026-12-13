# Website Majelis Tasbih Nusantara

Website resmi + dashboard admin Majelis Tasbih Nusantara.
Dibangun dengan **Laravel 12** (website) dan **Filament 3** (dashboard admin),
tampilan dengan Tailwind CSS dan Alpine.js.

---

## 1. Menjalankan di laptop (sekali klik)

**Syarat:** PHP 8.2 atau lebih baru sudah terpasang, plus koneksi internet saat pertama kali.
Jika belum ada PHP, pasang salah satu:

- **Laravel Herd** (paling mudah): https://herd.laravel.com/windows
- **XAMPP** versi PHP 8.2+: https://www.apachefriends.org

Lalu:

| Komputer | Cara |
|---|---|
| Windows | Klik dua kali **`JALANKAN-WINDOWS.bat`** |
| Mac | Klik dua kali **`jalankan-mac-linux.command`** (pertama kali: klik kanan → Open) |
| Linux | Jalankan `./jalankan-mac-linux.command` di terminal |

File itu otomatis:

1. Mencari PHP (PATH, XAMPP, Laragon, atau Herd).
2. Mengecek ekstensi PHP (intl, zip, sqlite, dll). Bila belum aktif, menawarkan untuk mengaktifkannya di `php.ini` (cadangan dibuat).
3. Mengunduh Composer bila belum ada.
4. Menginstall paket Laravel & Filament (pertama kali 2–5 menit).
5. Membuat database lokal **SQLite** (`database/database.sqlite`), jadi tidak perlu MySQL. Database langsung terisi semua kategori dan amalan dari web lama.
6. Membuka browser ke website.

Selanjutnya cukup klik file yang sama lagi. Langkah yang sudah selesai dilewati, jadi web langsung terbuka.

| | Alamat |
|---|---|
| Website | http://127.0.0.1:8000 |
| Dashboard admin | http://127.0.0.1:8000/admin |
| Email admin | `admin@majelistasbihnusantara.com` |
| Password awal | `GantiPassword123` (ganti di menu **Pengguna admin**) |

Biarkan jendela hitam tetap terbuka selama memakai website. Tutup jendelanya untuk mematikan server.

### Mencoba dari HP lewat Wi-Fi

Klik dua kali **`JALANKAN-DI-WIFI.bat`**, lalu buka alamat yang tampil (mis. `http://192.168.18.207:8080`) dari HP yang memakai Wi-Fi yang sama. Selama jendelanya terbuka, semua orang di Wi-Fi itu bisa membuka situs ini termasuk halaman login `/admin`, jadi **ganti dulu password awal admin**. Tombol Bagikan dan mode offline baru berfungsi penuh di situs asli yang memakai HTTPS.

---

## 2. Dashboard admin

| Menu | Fungsi |
|---|---|
| **Dasbor** | Ringkasan: jumlah amalan, berapa yang sudah diketik, tembang, total dibuka. Daftar amalan yang masih berupa PDF dan yang paling sering dibuka. |
| **Amalan** | Tambah/ubah amalan per kategori (ada tab Wirid, Sholawat, Doa, Tembang Dzikir). |
| **Kategori** | Tambah kategori baru, ubah urutan menu, pilih jenis *teks* atau *audio*. |
| **Lokasi pondok** | Alamat pondok/majelis (tampil di footer & halaman Tentang). |
| **Hari besar** | Hari besar Islam & NU (mis. haul). Tanggalnya dihitung otomatis tiap tahun. |
| **Event** | Berita dan jadwal event: banner, susunan acara, foto. Event yang sudah lewat otomatis masuk galeri. |
| **Live** | Siaran langsung YouTube: cukup judul dan link. Yang terbaru tampil paling atas di halaman Live. |
| **Pengaturan situs** | Font situs, teks beranda, foto Sang Sakaguru, teks Ikatan Ruhani, link Telegram/Facebook/Instagram/YouTube, pengumuman. |
| **Pengguna admin** | Tambah pengurus yang boleh login, ganti password. |

### Mengetik teks amalan (menggantikan PDF)

Buka **Amalan** → pilih amalan → bagian **Teks amalan** → **Tambah baris**. Tiap baris berisi:

- judul bagian (opsional),
- teks Arab (kolom kanan-ke-kiri),
- latin,
- arti,
- "dibaca berapa kali" (mis. 33×),
- catatan kecil.

Baris bisa diurutkan, disalin, dan dilipat. Selama teks masih kosong, pengunjung melihat PDF lama. Setelah diisi, otomatis tampil versi teks lengkap dengan tombol Latin/Arti, ukuran huruf, dan penghitung tasbih.

> Mohon teks Arab dan harakat dicek oleh ustadz/pengurus sebelum ditampilkan.

### Fitur lain

- **Amalan bulan ini:** isi kolom *Amalan bulan (Hijriah)*. Amalan otomatis muncul di beranda saat bulan itu tiba (kalender NU: hisab imkanur rukyah, tinggi hilal ≥ 3° dan elongasi ≥ 6,4°). Bila pengumuman LF PBNU berbeda, isi **Pengaturan situs → Umum → Koreksi kalender Hijriah**.
- **Hari besar Islam (`/kalender`):** daftarnya diisi di menu **Hari besar**, tanggal Masehinya dihitung otomatis dari kalender yang sama (`app/Support/Kalender.php`). Yang terdekat tampil di beranda. Di hosting, tabelnya dibuat lewat `/install` (langkah 8).
- **Event & Live (`/event`, `/live`):** bila banner event tidak diunggah, dibuatkan banner batik otomatis. Foto dikecilkan dulu di perangkat pengurus sebelum diunggah ke `public/uploads/event`. Tombol **Ingatkan saya** menyimpan event ke kalender jamaah (`app/Support/Pengingat.php`). Titik merah di menu muncul saat siaran terbaru sedang live di YouTube (`app/Support/Youtube.php`). Di hosting, tabelnya dibuat lewat `/install` (langkah 8).
- **Target penghitung tasbih:** bawaannya 33×. Bisa diubah per amalan.
- **PDF & audio:** unggah file langsung, atau isi link. File unggahan disimpan di `public/uploads`.
- **Membaca PDF:** langsung di halaman amalan, tanpa tab baru. Di HP digulir ke bawah (ketuk untuk layar penuh). Di laptop tampil sebagai kitab terbuka: klik halaman kiri atau tombol ← untuk lanjut, halaman kanan atau → untuk kembali. Tampilan kitab diatur di `resources/js/kitab.js` dan `resources/css/kitab.css`. PDF dari web lama diambil sekali lalu disimpan di `storage/app/pdf-lama` (boleh dihapus, akan diambil ulang).
- **Al-Qur'an (`/quran`):** 114 surat, bisa dicari dari nama, nomor, atau artinya. Di laptop tampil sebagai mushaf 604 halaman (`resources/js/mushaf.js`), di HP per ayat dengan latin dan terjemah (`resources/views/pages/surat.blade.php`). Isinya di `public/quran-data`: teks, latin, dan terjemah Kemenag RI (lewat equran.id), pembagian halaman dan juz dari Tanzil.net, font LPMQ Isep Misbah dari Lajnah Pentashihan Mushaf Al-Qur'an.
- **Foto Sang Sakaguru:** tampil paling atas di beranda HP. Foto bawaannya `public/images/sakaguru.webp`; untuk menggantinya, unggah di **Pengaturan situs → Beranda**.

---

## 3. File PDF & MP3 dari web lama

Data awal menautkan PDF/MP3 ke alamat lama (`https://majelistasbihnusantara.com/wp-content/uploads/...`).
Sebelum WordPress dimatikan, pilih **salah satu** cara berikut agar file tetap ada:

- **Cara A (disarankan):** di laptop, buka terminal di folder proyek lalu jalankan:
  ```
  php artisan mtn:unduh-media
  ```
  Semua PDF & MP3 akan diunduh ke `public/uploads` dan ditautkan ke amalannya.
- **Cara B:** di cPanel, biarkan folder `public_html/wp-content/uploads` tetap ada saat memasang web baru.

Alamat halaman lama (misalnya `/hasbi-robbbi-jalallah-2-2` atau `/category/doa/`) otomatis dialihkan ke alamat baru.

**Data yang perlu dicek pengurus:**
- *Ya Farijal Hamm Ya Kasyifal Ghamm*: di web lama, audionya sama persis dengan *Adrikni Sholawat*.
- *Hasbiyallahu Wakafa* punya dua rekaman. Yang kedua diberi nama "(rekaman 2)", silakan hapus jika tidak perlu.

---

## 4. Mengonlinekan di hosting cPanel (mis. IDwebhost)

> **Backup dulu WordPress yang lama**: file `public_html` dan database-nya (cPanel → Backup).

1. **Di laptop:** jalankan sekali sampai web terbuka (folder `vendor` dan `public/js/filament` terisi). Lakukan juga langkah 3 Cara A bila memilih itu.
2. **cPanel → Select PHP Version:** pilih PHP 8.2+ (8.3/8.4 juga bisa). Centang ekstensi `intl`, `zip`, `fileinfo`, `pdo_mysql`, `mbstring`. Di tab *Options*, set `upload_max_filesize` dan `post_max_size` ke `64M`.
3. **cPanel → MySQL Database Wizard:** buat database dan user, beri semua hak akses. Catat nama database, user, dan password.
4. **Zip folder proyek** tanpa folder `node_modules` dan tanpa `database/database.sqlite`. Upload ke **`/home/USERCPANEL/mtn-app`** (sejajar dengan `public_html`, bukan di dalamnya), lalu Extract.
5. **Pindahkan isi folder `mtn-app/public`** (termasuk `.htaccess`) ke `public_html`. Pindahkan dulu file WordPress lama ke folder cadangan, kecuali `wp-content/uploads` bila memakai Cara B.
6. **Edit `public_html/index.php`**, ganti baris:
   ```php
   $appPath = __DIR__.'/..';
   ```
   menjadi:
   ```php
   $appPath = __DIR__.'/../mtn-app';
   ```
7. **Edit `mtn-app/.env`:**
   ```
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://majelistasbihnusantara.com

   DB_CONNECTION=mysql
   DB_HOST=localhost
   DB_PORT=3306
   DB_DATABASE=nama_database
   DB_USERNAME=nama_user
   DB_PASSWORD=password_database

   ADMIN_PASSWORD=password-admin-yang-kuat
   INSTALL_KEY=isi-kata-acak-panjang
   ```
8. Buka **`https://majelistasbihnusantara.com/install?key=kata-acak-tadi`**. Tabel dan data awal otomatis dibuat (tanpa terminal).
9. **Kosongkan lagi `INSTALL_KEY=`** di `.env`, lalu login di `/admin`.

### Update fitur berikutnya

Ubah dan uji di laptop dulu. Setelah itu upload file yang berubah ke `mtn-app`. Jika ada perubahan tampilan (CSS/JS), upload juga isi `public/build` ke `public_html/build`. Folder `public/quran-data` dan `public/images` juga diunggah ke `public_html` (sekali saja).

---

## 5. Struktur singkat

```
app/Filament/            dashboard admin (Resources, Pages/Settings, Widgets)
app/Http/Controllers/    halaman publik
app/Models/              Category, Amalan, AmalanLine, HariBesar, Event, Live, Location, Setting, User
database/seeders/        data awal dari web lama
resources/views/pages/   tampilan: home, category, amalan, tembang, search, saved, about
resources/css|js/        Tailwind & Alpine (sudah di-build ke public/build)
tools/                   skrip bantu untuk JALANKAN-WINDOWS.bat
```

Mengubah tampilan (CSS/JS) memerlukan Node.js: `npm install` lalu `npm run build`.
Bila hanya mengubah isi lewat dashboard, Node.js tidak diperlukan.
#   M T N - N E W - W E B  
 