# Data batas P06

Snapshot BIG tanggal 6 Desember 2026 disimpan di `public/geo/balangan/` sebagai GeoJSON WGS84 untuk visualisasi.

| Berkas | Isi dan asal |
|---|---|
| `regency.geojson` | Satu fitur Balangan dari [BIG layer kabupaten 13](https://geoservices.big.go.id/rbi/rest/services/BATASWILAYAH/BATAS_WILAYAH/MapServer/13). |
| `districts.geojson` | Delapan fitur hasil penggabungan geometri desa berdasarkan `KDCPUM`. [BIG layer kecamatan 14](https://geoservices.big.go.id/rbi/rest/services/BATASWILAYAH/BATAS_WILAYAH/MapServer/14) menghasilkan 0 fitur Balangan. |
| `villages.geojson` | 157 fitur dari [BIG layer desa/kelurahan 0](https://geoservices.big.go.id/rbi/rest/services/BATASWILAYAH/BATAS_DESAKEL_AR/MapServer/0). `KDEPUM` menjadi `code` dan `KDCPUM` menjadi `district_code`. |

Filter ArcGIS `UPPER(wadmkk) LIKE '%BALANGAN%'`, `outSR=4326`, `returnZ=false`, dan `geometryPrecision=6`. Dataset desa dibagi menurut `WADMKC` saat diunduh. Hanya simpan kode, nama, kode induk untuk desa, dan geometri. Penyederhanaan coverage dengan toleransi 0,00015° menjaga sisi poligon yang berbagi batas. Validasi memeriksa Polygon/MultiPolygon, cakupan tanpa tumpang tindih, kecocokan dengan penggabungan per kecamatan, dan posisi titik demo. Berkas desa berukuran 640.512 byte dari 1.192.654 byte respons sumber. Batas BIG merupakan acuan visual.

Kode dan nama kedelapan kecamatan serta seluruh 156 desa/kelurahan aktif cocok dengan master. Satu selisih status adalah **Wonorejo (`63.11.01.2020`)**, yang ada pada BIG dan nonaktif di master. Poligonnya dipertahankan pada data batas agar cakupan Juai utuh. Pilihan filter desa tetap mengikuti master aktif. Sumber Rejeki (`63.11.01.2021`) cocok. Master tidak diubah.

Untuk review lokal, jalankan `php artisan db:seed --class=TemporaryDemoSeeder` setelah migrasi dan pastikan target database lokal. Seeder memperbarui fixture bertanda demo yang sudah ada dan menempatkan 12 titik ilustratif di poligon Paringin Timur. P06 menerima flag `illustrative` untuk label demo. P03 menampilkan titik demo berizin hanya pada lingkungan lokal dengan label **Lokasi Ilustrasi**.

Seeder dan cleanup memerlukan `APP_ENV=local` serta koneksi database loopback. Cleanup mencocokkan nama fixture, nomor dummy, pemilik tanpa akun, flag demo, dan nama file yang diharapkan. Jalankan regresi seeding/cleanup di database uji terisolasi.
