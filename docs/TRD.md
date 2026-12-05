# TRD v1.0

## Stack dan struktur
Laravel 13 tanpa starter kit, PHP 8.5.12 lokal, Livewire 4, Blade, Tailwind 4, maryUI 2.x, daisyUI 5, Alpine bawaan Livewire, Vite, Fortify tanpa registrasi publik, dan MariaDB 10.11.16 XAMPP. Verifikasi versi paket saat instalasi dan sertakan `composer.lock` serta `package-lock.json` pada commit yang diizinkan. Monolitik SSR, Eloquent, migrations, seeders, Laravel filesystem. Gunakan konvensi Laravel; komponen Livewire untuk form/filter/tabel, Blade untuk layout/publik. Action kecil untuk workflow lintas tabel bila berguna; jangan repository layer, event bus, SPA atau API terpisah tanpa kebutuhan.

## Bootstrap (setelah izin)
Siapkan Laravel di direktori kosong agar dokumen yang sudah ada terjaga. Tambahkan `livewire/livewire` 4.x, `robsontenorio/mary` 2.x, dan `laravel/fortify` pada fase M4 yang diizinkan. Buat tampilan login Blade/maryUI yang dilayani Fortify. Keluarkan `Features::registration()` dari fitur Fortify, hilangkan tautan/form signup, dan uji GET serta POST `/register`. Admin membuat akun pemilik. Perilaku pemulihan akun mengikuti keputusan A06 setelah disetujui.

Integrasikan daisyUI 5 dan sumber Blade maryUI ke Tailwind 4 melalui Vite. Gunakan Alpine bawaan Livewire satu kali. Periksa versi PHP/Composer/Node, resolusi dependensi, build CSS/JS, dan login/logout. Jalankan pengujian browser sesuai [rencana tes](TEST_PLAN.md).

Acuan paket [Fortify](https://laravel.com/docs/13.x/fortify), [Livewire 4](https://livewire.laravel.com/docs/4.x/installation), dan [maryUI](https://mary-ui.com/docs/installation).

## Database dan lingkungan
Gunakan `DB_CONNECTION=mariadb` dengan ekstensi `pdo_mysql`. Jalankan MariaDB via XAMPP dan uji koneksi pada host/port yang dikonfigurasi, charset `utf8mb4`, serta DB proyek dengan akun khusus berhak minimum. Simpan kredensial di `.env` dan gunakan `.env.example` tanpa rahasia. Gunakan DB uji terpisah sebelum reset/migrasi/seed untuk melindungi DB yang sudah ada. Jalankan server lokal Laravel dan Vite bila diperlukan. Tutup proses sementara setelah verifikasi.

Konfigurasi lokal memakai `127.0.0.1:3306` dan kolasi `utf8mb4_unicode_ci`. Akun `properti_balangan_app` hanya memiliki hak baca/tulis data pada `properti_balangan`. Akun `properti_balangan_test` memiliki hak baca/tulis data dan DDL yang diperlukan pengujian pada `properti_balangan_test`. Jalankan migrasi aplikasi dengan akun administratif yang berwenang ketika fase migrasi disetujui.

Isi `.env.testing` dari `.env.testing.example` dengan kredensial dan APP_KEY khusus pengujian. PHPUnit menetapkan target MariaDB lokal, nama database dan akun uji, serta path cache konfigurasi yang terpisah. Untuk perintah Artisan dengan `--env=testing`, pastikan `.env.testing` tersedia dan cache konfigurasi aplikasi telah dibersihkan agar Laravel memuat konfigurasi uji.

## Keamanan
Policies memeriksa role aktif dan kepemilikan dari server pada setiap akses privat/action Livewire. Middleware login/role; validasi server; CSRF framework; escaped Blade; query bound; hindari raw HTML dari pengguna; jangan expose ID sensitif atau kontak tanpa izin. Rate-limit login dan endpoint yang relevan. Hash password; session regen saat login. Nonaktifkan debug produksi; public document root. Tidak ada route registrasi admin/owner publik. Role admin tidak boleh dimanipulasi melalui form.

## Media
Simpan foto dengan nama acak di filesystem disk privat (usulan implementasi); validasi MIME aktual, ekstensi, ukuran, jumlah; tidak menerima SVG/executable. Sajikan melalui route/controller terotorisasi: public hanya scope visible, dashboard lewat policy; jangan gunakan public storage URL permanen yang melewati scope. Validasi ulang temporary upload dan bersihkan orphan setelah commit, rollback file baru bila transaksi gagal. Gunakan cache header yang tidak mempertahankan foto tersembunyi. Jangan memakai data nyata tanpa izin.

## Query dan UI
Filter kategori, lokasi, rentang harga dengan periode yang konsisten, dan fasilitas (usulan AND seluruh pilihan), pagination, debounce bila diperlukan, eager loading foto utama/kategori. Normalisasi WA menjadi digit internasional untuk wa.me; pesan default opsional berisi judul, tanpa data pribadi pengunjung. Gunakan tautan aman; nomor publik sesuai izin. Desain responsif dan state kosong/error/loading. Tidak ada pencarian eksternal/AI.

## Deployment dan verifikasi
Hosting belum dipilih. Pastikan PHP, ekstensi, MariaDB, document root public, HTTPS, file permissions, env dan backup sebelum deployment. Feature tests + browser Playwright wajib untuk fitur UI; Black Box manual sebagai hasil penelitian. Tidak ada hasil tes aplikasi saat ini. Rujuk docs/TEST_PLAN.md.
