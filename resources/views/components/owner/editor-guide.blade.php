@php
    $guides = [
        'general' => [
            ['o-home', 'Nama dan kategori', 'Gunakan judul yang mudah dikenali dan pilih jenis properti yang sesuai.'],
            ['o-document-text', 'Deskripsi', 'Jelaskan kondisi, keunggulan, dan lingkungan sekitar properti.'],
            ['o-wallet', 'Harga dan periode', 'Isi harga rupiah bulat untuk satu periode, bulanan atau tahunan.'],
            ['o-key', 'Ketersediaan', 'Pilih kondisi saat ini. Perubahan berlaku setelah disetujui admin.'],
        ],
        'location' => [
            ['o-map-pin', 'Wilayah dan alamat', 'Pilih kecamatan, lalu desa atau kelurahan yang sesuai. Isi alamat lengkap.'],
            ['o-map', 'Titik lokasi opsional', 'Gunakan titik properti yang sebenarnya. Titik baru tampil setelah admin mencatat persetujuannya.'],
        ],
        'features' => [
            ['o-squares-2x2', 'Jumlah kamar opsional', 'Spesifikasi kamar berlaku untuk Rumah, Kos, dan Ruko. Isi 0 jika tidak ada, atau kosongkan jika belum dicatat.'],
            ['o-check-circle', 'Fasilitas', 'Pilih fasilitas yang benar-benar tersedia di properti.'],
        ],
        'photos' => [
            ['o-photo', 'Foto untuk pengajuan', 'Unggah 1–5 foto JPEG, PNG, atau WebP. Ukuran maksimal 2 MB per foto.'],
            ['o-arrows-up-down', 'Foto utama', 'Letakkan foto terbaik di urutan pertama. Gunakan tombol panah untuk mengubah urutan.'],
        ],
        'publication' => [
            ['o-document-check', 'Dua persetujuan', 'Konfirmasikan izin menampilkan informasi properti dan nomor WhatsApp yang tercantum.'],
            ['o-clock', 'Pemeriksaan admin', 'Penawaran baru dan setiap perubahan disembunyikan sampai admin menyetujuinya. Jika diminta revisi, perbaiki lalu ajukan ulang.'],
        ],
    ];
@endphp

<aside class="admin-panel o03-guide" aria-label="Panduan Pengisian"
    x-data="{ expanded: false }" :data-expanded="expanded">
    <h2 class="o03-guide-heading"><x-icon name="o-information-circle" class="size-5" /> Panduan Pengisian</h2>
    <button type="button" class="o03-guide-toggle" aria-controls="o03-guide-content"
        :aria-expanded="expanded" @click="expanded = !expanded">
        <x-icon name="o-information-circle" class="size-5" />
        Panduan Pengisian
        <x-icon name="o-chevron-down" class="o03-guide-chevron size-4" />
    </button>
    <div id="o03-guide-content">
        @foreach ($guides as $tab => $items)
            <ul x-show="$wire.tab === '{{ $tab }}'" @if ($tab !== 'general') x-cloak @endif>
                @foreach ($items as [$icon, $title, $description])
                    <li>
                        <x-icon :name="$icon" class="size-5 shrink-0" aria-hidden="true" />
                        <div><h3>{{ $title }}</h3><p class="admin-muted">{{ $description }}</p></div>
                    </li>
                @endforeach
            </ul>
        @endforeach
    </div>
</aside>
