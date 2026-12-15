{{-- Jadwal adzan mini versi NU Online --}}
<div {{ $attributes->merge(['class' => 'rounded-2xl bg-hijau-tua px-4 py-3 text-white']) }}>
    <p class="mb-1 flex items-center gap-1.5 text-[13px] text-krem/80">
        📍 <span id="adzan-lokasi" class="font-semibold text-krem truncate">Mendeteksi lokasi…</span>
    </p>

    <div class="mb-3 rounded-lg bg-white/10 p-4">
        <p class="mb-0 text-[11px] text-krem/70 text-center menjelang-label">Menjelang Waktunya</p>
        <div class="flex items-baseline gap-2">
            <span id="adzan-nama" class="text-2xl font-bold text-emas uppercase">Subuh</span>
            <strong id="adzan-berikutnya" class="text-3xl font-bold text-emas">03:51</strong>
            <span id="adzan-hitung" class="text-sm text-krem/90 self-center">(--:--)</span>
        </div>
    </div>

    <div class="flex justify-between gap-1">
        @foreach ([
            'imsak' => ['Imsak', '🌙'], 
            'subuh' => ['Subuh', '🌅'], 
            'dzuhur' => ['Dzuhur', '☀️'], 
            'ashar' => ['Ashar', '🌤️'], 
            'maghrib' => ['Maghrib', '🌇'], 
            'isya' => ['Isya', '🌃']
        ] as $key => [$nama, $icon])
            <div class="flex flex-col items-center flex-1">
                <span class="text-lg mb-0.5">{{ $icon }}</span>
                <span class="text-[10px] text-krem/70 mb-0.5">{{ $nama }}</span>
                <span data-adzan="{{ $key }}" class="text-sm font-bold text-white">--:--</span>
            </div>
        @endforeach
    </div>
</div>

@push('scripts')
<script>
    (() => {
        const el = (id) => document.getElementById(id);
        const lokasi = el('adzan-lokasi'), berikutnya = el('adzan-berikutnya'), hitungEl = el('adzan-hitung');
        if (!lokasi) return;

        let sisa = null;
        const fmtWaktu = (seconds) => {
            const [h, m, s] = [seconds / 3600, (seconds % 3600) / 60, seconds % 60].map(n => Math.floor(n).toString().padStart(2, '0'));
            return `${h}:${m}:${s}`;
        };
        const tampilHitung = () => { if (sisa !== null) hitungEl.textContent = `(${fmtWaktu(Math.max(0, sisa))})`; };
        
        setInterval(() => {
            if (sisa === null) return;
            if (--sisa <= 0) { location.reload(); return; }
            tampilHitung();
        }, 1000);

        const gagal = () => {
            lokasi.textContent = 'Lokasi belum diketahui';
        };

        const apply = (d) => {
            lokasi.textContent = d.location;
            
            Object.entries(d.times).forEach(([key, jam]) => {
                const span = document.querySelector(`[data-adzan="${key}"]`);
                if (span) span.textContent = jam;
            });
            
            document.querySelectorAll('[data-adzan]').forEach((span) => {
                span.classList.toggle('font-bold', span.dataset.adzan === d.next.key);
            });
            
            berikutnya.textContent = d.next.time;
            document.getElementById('adzan-nama').textContent = d.next.name;
            sisa = d.next.seconds_until;
            tampilHitung();
            
            // Update label Menjelang/Waktu
            if (d.next.key === 'now' || sisa <= 0) {
                document.querySelector('.menjelang-label').textContent = 'Saatnya';
            } else {
                document.querySelector('.menjelang-label').textContent = 'Menjelang Waktunya';
            }
        };

        const ambilJadwal = async (url) => {
            try {
                const res = await fetch(url);
                if (!res.ok) throw new Error(res.status);
                apply(await res.json());
                return true;
            } catch (e) {
                return false;
            }
        };

        const viaIpServer = async () => {
            if (!await ambilJadwal('/adzan-sekarang')) {
                lokasi.textContent = 'Lokasi belum diketahui';
            }
        };

        const viaIpClient = async () => {
            try {
                const res = await fetch('https://api.bigdatacloud.net/data/reverse-geocode-client');
                const j = await res.json();
                if (Number.isFinite(j.latitude) && Number.isFinite(j.longitude)) {
                    if (await ambilJadwal('/adzan-sekarang?lat=' + j.latitude + '&lon=' + j.longitude)) return;
                }
            } catch (e) {}
            viaIpServer();
        };

        const viaGps = async () => {
            // Gunakan GPS browser untuk lokasi real-time
            if ('geolocation' in navigator) {
                navigator.geolocation.getCurrentPosition(
                    async (pos) => {
                        const lat = pos.coords.latitude;
                        const lon = pos.coords.longitude;
                        if (!await ambilJadwal('/adzan-sekarang?lat=' + lat + '&lon=' + lon)) {
                            gagal();
                        }
                    },
                    () => {
                        // Fallback ke IP jika GPS gagal
                        viaIpServer();
                    }
                );
            } else {
                viaIpServer();
            }
        };

        // Force GPS browser untuk lokasi akurat
        const deteksiOtomatis = async () => {
            if ('geolocation' in navigator) {
                viaGps();
                return;
            }
            viaIpClient();
        };

        deteksiOtomatis();
    })();
</script>
@endpush
