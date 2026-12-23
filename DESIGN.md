# Baseline visual Properti Sewaan Balangan

## S01 — Modern Architectural Login V2.1

[Referensi S01](docs/design/s01-login-v2.1.png) menetapkan formulir tanpa kartu di kiri dan panel foto properti di kanan. Header kiri memuat lambang resmi Kabupaten Balangan dan sakelar tema. Formulir dibatasi sekitar 422 px, dengan hak cipta rata tengah di bawahnya. Panel kanan memakai `images/auth/login-house.png` dengan rasio asli dan crop mengikuti ukuran panel. Caption **Ruang baru, peluang baru.** berada pada bidang warna sendiri. Di bawah 1024 px, panel foto disembunyikan dan formulir mengisi panel tunggal.

Login dan halaman pengaturan/reset kata sandi pemilik berbagi layout Plus Jakarta Sans, Heroicons, palet Warm Minimalist V2.0 dan Neutral Dark, serta preferensi tema yang sama dengan situs publik dan admin. Fokus V2.1 memberi satu ring pada kontainer input. Tombol mata dapat dioperasikan lewat keyboard dan mempertahankan isian saat visibilitas berubah. Pesan validasi tampil bersama formulir. Login menyediakan bantuan melalui admin, tanpa breadcrumb, tautan kembali ke beranda, atau registrasi publik.

Lambang disimpan lokal dari [portal resmi Pemerintah Kabupaten Balangan](https://balangankab.go.id/pages/lambang-daerah). Komponen mengikuti [maryUI Input](https://mary-ui.com/docs/components/input), [maryUI Button](https://mary-ui.com/docs/components/button), [tema daisyUI](https://daisyui.com/docs/themes/), dan [token Tailwind](https://tailwindcss.com/docs/theme). Alur yang sudah ada tetap mengikuti [Fortify](https://laravel.com/docs/13.x/fortify), [autentikasi Laravel](https://laravel.com/docs/13.x/authentication), dan [Password Broker](https://laravel.com/docs/13.x/passwords).

## Global Form & Dropdown Refinement V2.1

Input maryUI dan kolom pencarian memakai satu ring fokus pada kontainer. Ikon, prefiks, dan input berada dalam bidang yang sama. Kontrol tunggal seperti textarea tetap memiliki ring fokus sendiri. Nama aksesibel input dan textarea admin mengikuti label yang terlihat. Warna mengikuti Light Mode V2.0 dan Neutral Dark.

`x-admin.select` mengikuti perilaku Choices P01 dan mempertahankan `select` native sebagai sumber binding Livewire, termasuk saat opsi desa berubah setelah kecamatan dipilih. Daftar pemilik dan wilayah dapat dicari secara lokal. Menu pemilihan selebar trigger, membuka ke bawah selama ruang cukup, dan menggulir di dalam daftar. Menu pemilihan dan menu aksi admin memakai Popover API agar dapat melampaui batas kontainer yang bergulir. Escape, klik di luar, klik ulang trigger, dan pemilihan menutup menu. Pilihan dapat dioperasikan dengan panah, Enter, dan Tab. [maryUI Input](https://mary-ui.com/docs/components/input) · [maryUI Select](https://mary-ui.com/docs/components/select) · [maryUI Choices](https://mary-ui.com/docs/components/choices) · [maryUI Dropdown](https://mary-ui.com/docs/components/dropdown) · [Livewire Forms](https://livewire.laravel.com/docs/4.x/forms) · [Tailwind Focus](https://tailwindcss.com/docs/hover-focus-and-other-states)

Posisi panel diatur browser dan bertahan saat Livewire memperbarui opsi. Listener viewport tersedia selama panel terbuka dan dilepas saat panel ditutup atau komponennya ditinggalkan. [Livewire Navigate](https://livewire.laravel.com/docs/4.x/navigate)

## Global Light Theme Refinement V2.0

Token Light Mode berikut menjadi acuan warna A01–A06 dan P01–P06. Spesifikasi komposisi, tipografi, aset, dan perilaku halaman tetap mengikuti baseline masing-masing.

| Peran | Warna |
|---|---|
| Latar utama, sidebar, header, kartu | `#EAE4DB`, `#F3ECE2`, `#F8F4ED`, `#FFFCF7` |
| Primer/aktif, aksen | `#795548`, `#B77948` |
| Border struktur, border kontrol | `#D6C9B9`, `#897463` |
| Teks utama, teks sekunder, hover | `#302A25`, `#6D6258`, `#E5D8C8` |

`resources/css/theme.css` menghubungkan token terang ke warna dasar daisyUI yang dipakai komponen maryUI. Sidebar aktif serta tab dan pagination terpilih memakai cokelat dengan teks putih. Pilihan formulir memakai latar tint dan border primer, dengan fokus yang jelas. Kartu dan panel diagram memakai border struktural serta bayangan tipis. Warna ikon statistik mengikuti makna status; diagram memakai grid, legenda, dan tooltip yang membaca warna tema. Publik mempertahankan foto hero, aksen hangat, dan footer cokelat. Neutral Dark memakai konfigurasi yang sama dengan baseline. [daisyUI](https://daisyui.com/docs/themes/) · [Tailwind CSS](https://tailwindcss.com/docs/theme) · [maryUI](https://mary-ui.com/docs) · [Chart.js](https://www.chartjs.org/docs/latest/) · [Livewire Navigate](https://livewire.laravel.com/docs/4.x/navigate)

## Layout publik P01–P06

`components/layouts/public.blade.php` memakai komponen header dan footer di `components/public` dengan satu daftar navigasi. Header mempertahankan status aktif berdasarkan route, menu seluler, aksi Mulai Cari, dan pilihan tema. Slot head memuat aset halaman seperti peta P06.

Footer membentang selebar halaman hingga dasar, dengan permukaan cokelat pada tema terang dan Neutral Dark pada tema gelap. Konten menggunakan container dan branding yang sama dengan navbar, diikuti lima tautan navigasi, empat filter kategori, dan info wilayah Balangan. Copyright rata kiri di bawah garis pemisah. Pada ponsel, konten menjadi dua kolom. Header dan footer publik tidak menyediakan login/logout.

## P01 — Beranda

Baseline M5.7.2 memakai [referensi P01 Beranda](docs/design/P01-Beranda.png). Perilaku katalog dan akses publik mengikuti [PRD](docs/PRD_MVP.md) serta [aturan bisnis](docs/BUSINESS_RULES.md).

| Area | Baseline P01 |
|---|---|
| Desktop | Navbar krem, hero foto arsitektur dengan teks di kiri, dan bar pencarian yang menumpang batas bawah hero. Empat kartu kategori dan enam kartu properti masing-masing satu baris mulai lebar 1280 px. Footer cokelat empat kolom. |
| Seluler | Tautan navbar melalui menu lipat. Hero mempertahankan teks dan aksi utama di depan foto. Pencarian tersusun dalam beberapa baris. Kategori dan kartu properti masing-masing dua kolom. |
| Visual | Plus Jakarta Sans, Heroicons melalui maryUI, latar krem `#faf5ef`, teks cokelat tua `#352219`, aksi `#714735`, dan aksen persik `#eac09f`. |
| Penyesuaian | Empat kategori Rumah, Kos, Tanah, Ruko. Lokasi di Kabupaten Balangan, Kalimantan Selatan, dengan periode bulanan/tahunan. Kartu menyediakan pratinjau dan tidak memiliki wishlist. |

P01 menampilkan maksimal enam penawaran publik terbaru dengan foto utama yang dilayani rute foto publik. Pilihan kategori menyaring kumpulan kartu yang tampil. Form pencarian membawa kata kunci, kecamatan, kategori, dan periode ke P02. Tautan setiap kartu membuka detail P03.

Playwright memverifikasi desktop 1536 px, tablet 810 px, dan seluler 390/320 px. Pencarian, hasil kosong, reset, pilihan kategori, detail, menu seluler, serta login/logout lulus tanpa error console. Pemeriksaan visual 1440/768/390 px mempertahankan label hero, palet krem, kerapatan teks kartu, dan bayangan tipis dari referensi statis.

### Refinement P01 V1.1

- Navbar memakai ikon bulan untuk beralih ke tema gelap dan matahari untuk kembali ke tema terang. Kunjungan pertama memakai tema terang. Preferensi disimpan di browser.
- Kecamatan, kategori, dan periode memakai Choices single selection dari maryUI 2.9.11. Kontrol bersudut bulat, bayangan tipis, dan pilihan aktif beraksen cokelat/persik melanjutkan palet Warm Minimalist pada kedua tema. Form dan kartu berbagi status pilihan melalui Livewire dengan perubahan lokal.
- Klik kategori menerapkan pencarian dengan pilihan itu. Klik ulang kategori aktif atau pilih Lihat Semua untuk menghapus filter dan menampilkan kembali penawaran terbaru. Layout, foto, dan kategori P01 mengikuti baseline awal.

Acuan komponen dan gaya tersedia pada [Choices](https://mary-ui.com/docs/components/choices), [Theme Toggle](https://mary-ui.com/docs/components/theme-toggle), [Customizing](https://mary-ui.com/docs/customizing), dan [demo Orange](https://orange.mary-ui.com/).

### Refinement P01 V1.2 — Neutral Dark dengan Brown Accent

| Peran | Warna |
|---|---|
| Latar halaman, navbar dan footer | `#18181B`, `#202023` |
| Permukaan dropdown, kartu, pencarian dan dialog | `#27272A` |
| Border struktural | `#3F3F46` |
| Teks utama dan sekunder | `#E4E4E7`, `#A1A1AA` |
| Tombol primer dan aksen identitas | `#795548`, `#C9A58B` |

Overlay hero memakai abu-abu netral yang memudar dari area teks ke foto. Foto kartu dan hero memakai aset asli dengan warna alami. Hover dan pressed memakai tingkat abu-abu yang konsisten. Aksen dipakai pada tautan, ikon, fokus, dan penanda pilihan. Border kontrol memakai `#888891` agar terbaca pada permukaan netral.

Token tema gelap V1.2 menjadi acuan halaman publik. Tema terang, susunan responsif, dan aset P01 tetap menjadi baseline pembanding. [Tema daisyUI](https://daisyui.com/docs/themes/) · [Theme Toggle maryUI](https://mary-ui.com/docs/components/theme-toggle) · [WCAG 2.2 — kontras teks](https://www.w3.org/WAI/WCAG22/Understanding/contrast-minimum.html) · [WCAG 2.2 — kontras kontrol](https://www.w3.org/WAI/WCAG22/Understanding/non-text-contrast.html)

Playwright mengonfirmasi warna dan tata letak tema terang cocok dengan V1.1 pada 1536 dan 390 px. Pada tema gelap, kontras minimum di area teks hero adalah 9,18:1 pada ukuran yang diuji (1536/768/390/320 px). Kontras teks tombol primer 6,55:1 saat diam, 5,30:1 saat hover, dan 8,42:1 saat ditekan. Label dropdown saat ditekan mencapai 4,68:1, border dropdown 4,24:1, dan penanda pilihan 5,28:1 terhadap permukaannya.

### Refinement P01 V1.3

- Choices kecamatan, kategori, dan periode menutup saat pemicu ditekan ulang, saat klik di luar, saat Escape, setelah opsi dipilih, atau saat Choices lain dibuka. Tab memindahkan fokus, panah menyorot opsi, dan Enter atau Spasi memilih opsi yang disorot.
- Kolom kata kunci memakai ring fokus pada wadah sesuai tema. Tombol hapus muncul saat kolom terisi, lalu mengembalikan fokus ke kolom setelah kata kunci dihapus.
- **Semua Kategori** muncul hanya ketika kategori aktif. Reset ini menyinkronkan kartu kategori dan Choices tanpa menghapus kata kunci, kecamatan, atau periode. **Cari** dan **Lihat Semua Properti** mengirim kata kunci dan filter yang sama ke `/katalog`.

## P02 — Katalog properti

Baseline M5.7.3 memakai [mockup P02](docs/design/P02-Katalog.png), navbar, footer, Plus Jakarta Sans, Heroicons, dan token terang/Neutral Dark P01 V1.2.

| Area | Baseline P02 |
|---|---|
| Header | Hero foto lokal `images/hero/katalog.webp` dengan judul dan deskripsi di kiri. Gradasi mengikuti P04: horizontal di desktop dan vertikal di seluler, memakai token latar tema. |
| Desktop | Sidebar filter di kiri. Pencarian, jumlah hasil, pengurutan, dan grid tiga kolom di kanan. Sembilan penawaran per halaman. |
| Tablet dan seluler | Grid dua kolom di tablet dan satu kolom pada ponsel. Panel filter bisa dibuka di atas hasil saat layar sempit. |
| Kartu | Foto utama, kategori, status tersedia, lokasi, sampai tiga fasilitas, harga per periode, dan tautan detail. |
| Interaksi | Form GET menjaga filter di URL, pagination, dan tautan P03. Kolom pencarian memakai ring fokus di wadah. Pilihan lokasi memakai select native dengan ikon, tinggi, border, dan panah yang seragam. Saat kecamatan berubah, desa/kelurahan direset. |
| Rentang harga | Minimum dan maksimum rupiah dapat diisi langsung dan satu batas boleh kosong. Pilih periode bulanan atau tahunan untuk menerapkan rentang atau mengurutkan harga. Jika nilai tidak valid, panel menampilkan pesan di dekat input dan mempertahankan isian yang bisa diperbaiki. |

Tampilan kosong dan kesalahan filter memakai permukaan netral dengan instruksi pemulihan. Tautan detail, foto, dan kontak menggunakan pemeriksaan visibilitas yang sama dengan katalog. [Referensi Orange maryUI](https://orange.mary-ui.com/) · [Kustomisasi maryUI](https://mary-ui.com/docs/customizing)

Playwright memverifikasi tema terang dan gelap di desktop 1536 px dan ponsel 390 px, serta dua kolom pada tablet 810 px. Pemeriksaan mencakup pagination, filter bertingkat, perpindahan dari P01, detail dan foto, pengurutan harga, serta tampilan kosong dan pesan kesalahan.

## P03 — Detail properti

Baseline M5.7.4 memakai [referensi P03](docs/design/P03-%20Detail-Properti.png), dengan navbar, footer, Plus Jakarta Sans, Heroicons, dan token terang/Neutral Dark P01 V1.2.

| Area | Baseline P03 |
|---|---|
| Breadcrumb | Beranda, katalog dengan filter asal, kategori, dan judul properti. Breadcrumb maryUI menyederhanakan jalur pada layar sempit. |
| Galeri | Foto pertama tampil besar, foto lainnya menjadi thumbnail, dan maksimal lima foto dapat dipilih. Tombol navigasi dan modal pembesar menyinkronkan foto aktif; modal mendukung Escape dan tombol panah. |
| Informasi | Harga dan periode sewa serta WhatsApp pemilik ditempatkan pada panel ringkas. Tombol kontak memakai logo WhatsApp SVG lokal dan mempertahankan rute kontak yang ada. Deskripsi, ketentuan pembayaran bila ada, fasilitas, alamat, dan nama pemilik memakai data penawaran. |
| Lokasi V1.3 | Kartu Lokasi Properti berada di bawah Informasi Pemilik. Koordinat asli dengan persetujuan berlaku menampilkan preview Leaflet satelit MapTiler dan pin properti. Demo lokal dengan persetujuan diberi label **Lokasi Ilustrasi** dan tautan Google Maps tetap berbasis alamat. Peta jalan OSM menggantikan satelit saat key kosong atau tile gagal. **Buka di Google Maps** membuka koordinat berizin atau pencarian alamat jika titik publik tidak tersedia. |
| Batas tampilan | Tidak menampilkan wishlist, status verifikasi, atau atribut yang tidak tersimpan pada skema. Foto, kontak, dan detail lokasi tetap berada pada halaman detail yang hanya dapat diakses melalui scope publik yang sama dengan katalog. |
| Seluler | Galeri dan thumbnail dapat dipakai dengan sentuhan. Ringkasan harga dan kontak mengikuti galeri; kartu pemilik dan lokasi mengikuti informasi alamat. Semua panel tersusun satu kolom tanpa overflow. |

### P03 V1.2 dan refinement pengurutan katalog

- Breadcrumb berisi **Katalog › Detail Properti**. Tautan Katalog membawa kembali filter, urutan, dan halaman asal.
- Spesifikasi kamar muncul sebelum deskripsi. Kartu P01/P02/P06 dan popup P06 memakai ikon dan label kamar yang sama. Tampilkan 0 jika tercatat, sembunyikan nilai kosong dan kategori Tanah.
- Dropdown **Urutkan** di P02 memakai panel pilihan dengan token terang dan Neutral Dark. Terapkan pilihan ke hasil saat periode sudah dipilih, atau buka panel periode dengan petunjuk jika pengguna memilih urutan harga tanpa periode.

## P04 — Tentang Kami

P04 mengikuti [referensi Tentang Kami](docs/design/p04-tentang-kami.png), berbagi navbar, footer, Plus Jakarta Sans, Heroicons, dan token tema P01 V1.2.

| Area | Baseline P04 |
|---|---|
| Navigasi V1.1 | Tanpa breadcrumb; hero langsung mengikuti navbar dengan padding teks desktop 2,5 rem. Item navbar Tentang Kami membuka `/tentang-kami` dan ditandai aktif; navbar, toggle tema, aksi pencarian, dan footer tetap dari layout publik bersama. |
| Hero | Foto arsitektur lokal sebagai bidang lebar, overlay terang/gelap, label Tentang Kami, judul Properti Balangan, dan deskripsi faktual platform. |
| Tujuan dan manfaat | Dua panel menjelaskan fungsi promosi/pencarian, manfaat bagi calon penyewa dan pemilik, serta informasi yang terstruktur. Tidak memuat klaim statistik, legalitas, atau verifikasi. |
| Layanan | Empat tautan kartu Rumah, Kos, Tanah, dan Ruko menuju filter kategori katalog. |
| Cakupan wilayah | Cutout transparan lokal yang dibersihkan dari pola latar `public/images/tugu-paringin.png`, serta delapan kecamatan; setiap nama membuka katalog dengan filter kecamatan terkait. Sumber asli tetap dipertahankan. |
| Seluler | Panel tujuan/manfaat menjadi satu kolom, kategori dua kolom, foto cakupan berada di atas daftar wilayah, dan tautan dapat digunakan dengan sentuhan tanpa overflow. |

### Refinement P04 V1.1 + hero P02

P04 memakai `images/hero/tentang-kami.webp` dan P02 memakai `images/hero/katalog.webp`. Kedua WebP dikonversi dari PNG panorama lokal 1916 x 821 dengan kualitas 90; sumber PNG dipertahankan. Gradasi mengikuti token Warm Minimalist/Neutral Dark, solid sampai 30% lebar desktop agar sambungan foto halus.

Foto desktop mengisi 75% lebar di kanan dengan `object-fit: cover` dan `object-position: right center`. Tinggi P02 memakai clamp 14rem/23vw/22rem dan P04 17rem/26vw/25rem. Pada seluler, foto selebar hero dengan tinggi 11rem (P02) atau 13rem (P04); gradasi vertikal memisahkan foto dan area teks tanpa memperbesar gambar untuk mengisi seluruh tinggi konten. Tipografi dan komponen lain mengikuti baseline sebelumnya.

Verifikasi aset baru menggunakan Playwright CLI di port 8000 dan CSS build pada desktop 1440 serta seluler 390 px dalam kedua tema: gambar berhasil dimuat, crop dan keterbacaan teks diperiksa langsung, tanpa overflow horizontal.

Manfaat Platform menampilkan judul Pencarian terarah, Promosi pemilik, dan Informasi tertata, masing-masing dengan deskripsi dan Heroicons outline sejajar di awal baris. Kedua panel memakai alignment atas, ukuran judul, permukaan, serta jarak ikon yang sama. Daftar manfaat memakai jarak 1 rem dan deskripsi 0,87 rem dengan line-height 1,55.

Playwright CLI memverifikasi P02/P04 di port 8000 dengan CSS build pada 1440 dan 390 px dalam kedua tema. Hero, crop foto, tipografi, panel dan footer diperiksa tanpa overflow horizontal. Tautan kategori/wilayah, toggle tema, panel filter seluler, pencarian kosong, reset, dan validasi rentang harga diuji langsung. HTTP 422 saat rentang salah merupakan respons validasi yang diharapkan.

## P05 — Panduan

P05 mengikuti [referensi Panduan](docs/design/p05-panduan.png) dengan hierarki yang dirapikan untuk alur baca panjang. Halaman memakai layout publik, Plus Jakarta Sans, Heroicons, warna dan tema P01 V1.2.

| Area | Baseline P05 |
|---|---|
| Navigasi dan hero V1.2 | Tanpa breadcrumb dan badge. Navbar Panduan aktif, judul/deskripsi dan aksi katalog tetap. Hero memakai ilustrasi kos lokal `images/beranda/kos.webp`, overlay horizontal desktop dan vertikal seluler mengikuti token tema. |
| Calon penyewa | Empat langkah berurutan: cari, gunakan filter, tinjau detail, hubungi pemilik lewat WhatsApp. Kartu responsif berpindah dari empat kolom menjadi dua kolom. |
| Pemilik | V1.1 memakai dua kartu maryUI statis untuk jalur akun pemilik dan bantuan admin. Empat langkah vertikal terhubung garis tipis, dari pemilihan jalur hingga publikasi dan review perubahan. CTA login dihapus dari seluruh layout publik dan Panduan. Rute Fortify `/login` tetap dapat dibuka langsung. |
| Promosi dan kontak V1.2 | Panel netral dengan logo WhatsApp SVG lokal berwarna cokelat/persik menggantikan foto promosi. Logo yang sama menandai jalur bantuan admin. CTA pil memakai token primer situs, tanpa hijau WhatsApp. Kontak dari `ADMIN_WHATSAPP_NUMBER` melalui konfigurasi services. CTA tidak tampil jika nomor kosong atau tidak valid. Pesan `halo ka, saya mau promosikan properti saya`. |
| Ketentuan | Lima judul dengan ikon Heroicons outline mencakup informasi, foto, harga dan periode, lokasi, serta persetujuan pemilik. Grid tiga kolom pada layar lebar, dua di tablet, dan satu di ponsel. Catatan batas tinjauan admin berada di bawah daftar. Rincian mengikuti A01–A04. |
| FAQ dan CTA | FAQ maryUI satu kolom menampilkan jawaban tepat di bawah pertanyaan. Tombol Mulai Cari Properti berbentuk pil tanpa bayangan, sejajar dengan judul dan deskripsi pada layar lebar, serta selebar panel konten pada seluler. |
| Seluler | Hero tersusun vertikal, langkah penyewa dua kolom, kartu jalur pemilik dan FAQ satu kolom, serta tombol promosi dan CTA melebar penuh. |

Playwright CLI memverifikasi V1.1 pada lebar 1280 dan 390 px dalam tema terang dan Neutral Dark tanpa overflow horizontal. Pemeriksaan mencakup kartu informatif, langkah vertikal, ketentuan, menu seluler, FAQ, fokus keyboard dan navigasi CTA katalog, serta login langsung. WhatsApp diuji dalam keadaan nonaktif dan dengan nomor uji yang membuka tab baru melalui intersepsi lokal.

### Refinement P05 V1.2

Hero tidak memakai foto P01 dan tidak menampilkan label Properti sewaan di Balangan. Judul tetap di kiri dan gambar di kanan pada desktop, lalu tersusun vertikal pada ponsel. Warna foto alami dengan overlay token tema. Panel admin, ikon dan tombol mengikuti Warm Minimalist/Neutral Dark; aset WhatsApp P03 tidak diubah.

FAQ mencakup pencarian lewat katalog/wilayah dengan filter kategori, kecamatan, desa/kelurahan, periode dan harga; pengajuan melalui akun buatan admin atau bantuan admin; biaya yang ditanyakan melalui WhatsApp; review ulang dan penyembunyian selama pemeriksaan/revisi; serta batas pemeriksaan informasi tanpa pemeriksaan legalitas atau inspeksi fisik. Registrasi publik tetap tidak tersedia.

Jarak bagian desktop 2,5 rem dan seluler 1,75 rem. Deskripsi langkah diperbesar untuk keterbacaan, FAQ memakai judul 0,92 rem dan isi 0,9 rem. Tombol WhatsApp aktif tanpa teks fallback. Playwright CLI di port 8000 dengan CSS build memeriksa 1440/390 px pada kedua tema, seluruh FAQ dengan mouse/keyboard, CTA katalog, dan tab WhatsApp melalui intersepsi lokal tanpa mengirim pesan. Tidak ada overflow horizontal atau error console.

## P06 — Wilayah

Referensi [P06-wilayah.png](docs/design/P06-wilayah.png) menempatkan filter dan daftar di samping peta, dengan ringkasan dan legenda di area peta. Tahap M5.7.7A menyiapkan GeoJSON kabupaten/kecamatan/desa, basemap jalan OSM, cluster, ringkasan, dan pembacaan titik berizin.

P06 di `/wilayah` memakai hero ringkas tanpa breadcrumb. Siluet delapan kecamatan di `public/images/hero/balangan.svg` diturunkan dari GeoJSON BIG lokal. Visual berada di kanan dan latarnya mengikuti gradasi Warm Minimalist/Neutral Dark. Pada ponsel siluet diperkecil agar judul, deskripsi, dan awal peta tetap terlihat.

Viewport awal dan reset seluruh wilayah mengikuti bounds kabupaten. Kecamatan memakai garis lebih tipis, batas desa terpilih memakai garis putus, dan marker berhuruf cocok dengan legenda. Marker dan kelompok titik membuka popup dari data publik. Pilihan kecamatan/desa, kategori, periode, dan harga tetap menyinkronkan daftar dan ringkasan. Pada ponsel **Filter & hasil** membuka drawer. [Data batas P06](docs/GEO_P06.md)

Toolbar **Peta**, **Satelit**, dan **Lokasi Saya** berada di atas peta. Ganti peta dasar untuk melihat tampilan jalan atau satelit pada posisi dan zoom yang sama. Layar penuh mengaktifkan roda mouse dan gestur scroll/pinch touchpad. Klik ganda dan pinch layar sentuh juga tersedia. Keluar dari layar penuh mengembalikan scroll ke halaman. Jika satelit tidak tersedia, status menjelaskan bahwa OSM ditampilkan. Lokasi Saya menampilkan titik biru dan lingkaran akurasi untuk posisi di Balangan, dengan pesan terpisah untuk penolakan, timeout, atau lokasi di luar batas.

## A01 — Dashboard Admin V2.2

Baseline [terang](docs/design/a01-dashboard-admin-v2.2-light.png) dan [gelap](docs/design/a01-dashboard-admin-v2.2-dark.png). Warna terang memakai latar krem, panel putih dan aksen cokelat. Warna gelap memakai latar arang, panel netral dan aksen persik. Tipografi memakai Plus Jakarta Sans.

| Area | Baseline A01 |
|---|---|
| Layout admin | Sidebar berisi navigasi utama dan footer Lihat Website, Pengaturan Profil, serta Keluar. Sidebar desktop dapat diringkas. Ponsel memakai drawer. Header memuat tombol sidebar, judul, satu toggle tema dan dropdown akun beravatar inisial. |
| Ringkasan | Enam kartu statistik. Grid berpindah dari enam kolom di desktop lebar ke tiga di tablet dan dua di ponsel. |
| Grafik | Tren enam bulan, doughnut publikasi dengan total di tengah, batang kategori dan batang horizontal delapan kecamatan. Grafik tersusun dua per baris di desktop dan bertumpuk pada layar sempit. Nilai nol dipertahankan saat data kosong. |
| Pengajuan | Lima pengajuan pending terbaru. Periksa membuka ringkasan pengajuan yang diotorisasi. Pengaturan Profil menampilkan data akun baca saja. Menu modul lanjutan tampil nonaktif, dan tautan Lihat semua menunggu halaman antrean. |

Implementasi memakai komponen [layout maryUI](https://mary-ui.com/docs/layout), [statistik](https://mary-ui.com/docs/components/statistic), [tabel](https://mary-ui.com/docs/components/table), dan [chart](https://mary-ui.com/docs/components/chart). Warna dan siklus grafik memakai [API Chart.js](https://www.chartjs.org/docs/latest/developers/api.html).

### A01 V2.3 — Sidebar

Sidebar desktop setinggi viewport dan header tetap terlihat saat panel utama bergulir. Toggle berada di bagian atas sidebar. Mode ringkas menyisakan ikon menu, penanda halaman aktif, serta tooltip pada hover dan fokus keyboard untuk tautan. Ikon garis tiga membuka sidebar, dan lebar konten mengikuti transisi sidebar. Pilihan ringkas tersimpan di browser.

Lihat Website berada di kiri bawah. Pengaturan Profil dan Keluar tersedia melalui dropdown avatar. Pada tablet dan ponsel, tombol menu di header membuka drawer dengan label lengkap.

## A02 — Kelola Penawaran V1.0

`/admin/properti` memakai layout A01 V2.3 dan palet terang serta gelap yang sama. Tiga statistik diikuti tab status, filter, hasil, dan pagination. Tab memakai tombol maryUI agar dapat dioperasikan dengan keyboard dan jumlahnya diperbarui setelah perubahan data.

Di area lebar, daftar memakai tabel dengan thumbnail utama. Di area sempit, baris tersusun menjadi panel ringkas dengan label kolom dan menu aksi yang tetap dapat dijangkau. Drawer kanan menampilkan detail baca saja, termasuk visibilitas publik sebagai nilai terpisah. Penghapusan memerlukan konfirmasi pada modal.

Tambah Penawaran dan Edit membuka editor bersama A04. Periksa membuka A03 untuk pengajuan pending. [Tabel maryUI](https://mary-ui.com/docs/components/table) · [Drawer maryUI](https://mary-ui.com/docs/components/drawer) · [Pagination Livewire](https://livewire.laravel.com/docs/4.x/pagination)

## A03 — Pemeriksaan Penawaran V2.2

A03 memakai layout admin V2.3 dan [referensi antrean serta preview](docs/design/a03-pemeriksaan-v2.2.png). Kartu Menunggu dan Riwayat membuka daftar masing-masing dengan jumlah aktual. Pencarian mencocokkan judul dan pemilik, disertai filter kategori, pilihan urutan, dan pagination. Antrean memakai waktu pembaruan pengajuan dari terlama, sedangkan riwayat memakai waktu keputusan dari terbaru. Foto utama preview dimuat setelah modal dibuka. [Modal maryUI](https://mary-ui.com/docs/components/modal)

Detail memakai dua kolom 60:40 pada desktop dan satu kolom pada ponsel. Galeri memuat foto aktif melalui rute privat. Panel kanan menampilkan pemilik, persetujuan yang tercatat, kelengkapan, dan riwayat. Aksi persetujuan dan revisi mengonfirmasi keputusan melalui modal. Riwayat menunjukkan keputusan tersimpan dan data properti terkini karena skema belum menyimpan salinan data per pengajuan.

### A03 V2.3 — Konsistensi visual dengan A02

A02 Kelola Penawaran menjadi acuan kartu statistik, filter, tombol, tabel responsif, pagination, dan keadaan kosong. Kartu Menunggu dan Riwayat memakai satu permukaan per kartu dengan border serta latar ikon beraksen cokelat pada halaman aktif. Preview, detail, dan konfirmasi keputusan mengikuti token admin untuk permukaan, teks sekunder, fokus, dan aksen riwayat dalam Light Mode dan Neutral Dark Mode.

## A04 — Modern Property Editor V2.0

Editor Tambah dan Edit mengikuti [referensi V2.0](docs/design/a04-property-editor-v2.0.png) dan layout admin A02/A03. Bilah aksi memuat Batal, Simpan Draft, dan Publikasikan. Lima tab horizontal mempertahankan isian dan berpindah ke bagian pertama yang gagal divalidasi. Pada layar sempit, tab dapat digulir di dalam bilahnya dan panel panduan berpindah ke bawah form. Panduan menampilkan foto utama penawaran bila tersedia.

Kartu ikon kategori dan fasilitas memakai pilihan radio atau checkbox native. Lokasi memakai dropdown wilayah bertingkat dan peta P06 yang dimuat saat tab Lokasi dibuka, dengan isian koordinat sebagai alternatif. Kontrol foto dapat dioperasikan tanpa drag dan posisi pertama menjadi foto utama. Persetujuan informasi properti, WhatsApp, dan koordinat masing-masing memiliki waktu WITA serta sumber.

## A05 — Pengelolaan Pemilik dan Akun V2.1

[Referensi A05 V2.1](docs/design/a05-owner-management-v2.1.png) menggunakan layout admin V2.3, aksen cokelat, dan permukaan Neutral Dark. Daftar menampilkan tiga statistik, pencarian nama/email/WhatsApp, filter status termasuk Tanpa Akun, serta pagination. Baris menjadi kelompok dua kolom pada area sempit sehingga identitas, status, dan aksi Detail tetap terlihat.

Detail memakai satu bidang identitas dan kontak, tab Daftar Properti dan Pengaturan Akun, serta ringkasan properti di sisi kanan pada desktop. Ringkasan turun ke bawah pada ponsel. Modal Tambah Pemilik ditampilkan di tengah dan menjelaskan pengiriman email saat toggle akun aktif. Komponen berupa statistik, tabel, avatar, modal, input, dan toggle maryUI. [Komponen maryUI](https://mary-ui.com/docs/components/table)

## A06 — Pengelolaan Kategori dan Fasilitas V2.0

[Referensi A06 V2.0](docs/design/a06-master-data-v2.0.png) memakai dua statistik dan tab Kategori Properti serta Fasilitas Properti. Kategori bawaan memakai foto P01, kategori baru memakai ikon yang dipilih, dan fasilitas memakai kartu ikon ringkas. Grid empat kolom pada desktop menyesuaikan lebar layar. Label status tetap terbaca tanpa mengandalkan warna.

Pencarian dan filter berada bersama aksi tambah. Tambah dan edit memakai modal tengah dengan pilihan ikon berlabel. Perubahan status memakai modal konfirmasi dengan keterangan dampak terhadap pilihan baru dan relasi lama. [Card maryUI](https://mary-ui.com/docs/components/card) · [Modal maryUI](https://mary-ui.com/docs/components/modal)

## O01 — Dashboard Pemilik V1.0

[Referensi O01 V1.0](docs/design/o01-dashboard-pemilik-v1.0.png) menerapkan Warm Minimalist V2.0, Neutral Dark, dan kontrol Unified Form V2.1 pada layout bersama admin. Logo resmi Kabupaten Balangan menandai ruang kerja pemilik. Sidebar memuat Dashboard dan Kelola Penawaran, dengan Lihat Website di bawah. Menu avatar membuka informasi profil dan menyediakan Keluar.

Empat statistik memakai warna status dan tersusun dua kolom pada ponsel. Panel revisi muncul ketika ada penawaran yang perlu diperbaiki dan membuka daftar terkait beserta akses ke catatan tiap penawaran. Tabel menampilkan sampai tiga penawaran menurut waktu dibuat dan berubah menjadi baris bertumpuk pada layar sempit. Detail membuka ringkasan baca-saja. Tambah Penawaran, Kelola Penawaran, dan Lihat Semua tampil nonaktif sampai modul lanjutan tersedia. Hubungi Admin memakai nomor WhatsApp dari konfigurasi.

### O01 V2.1 — Refinement Dashboard Pemilik

[Referensi O01 V2.1](docs/design/o01-dashboard-pemilik-v2.1.png) menjadi baseline untuk banner sapaan berfoto arsitektur, empat statistik, ilustrasi penawaran kosong, dan panel Dukungan Pemilik. Banner memakai WebP 2172 × 724 dari aset arsitektur O01, dengan rumah di kanan dan lapisan cokelat untuk kontras sapaan. Header dan sidebar bersama mempertahankan Light Theme V2.0, Neutral Dark, menu akun, dan menu seluler. Sapaan tidak memuat label ruang kerja atau tombol Tambah Penawaran.

Kartu statistik memakai aksen warna status, angka tabular, dan deskripsi singkat. Dipublikasikan menghitung semua penawaran berstatus terbit, termasuk yang tersewa. Pada ponsel kartu menjadi dua kolom, ilustrasi berada di atas pesan kosong, dan panel bantuan membungkus tombol ke baris kedua. Lihat Semua menuju O02. Buat Penawaran Pertama membuka O03. Panel bantuan memakai ikon headset dan aksen gelombang. Tombol Hubungi Admin memakai logo WhatsApp lokal dan dinonaktifkan saat nomor admin tidak tersedia. Panel revisi, tabel terisi, dan dialog detail tetap menggunakan alur O01.

## O02 — Kelola Penawaran Pemilik V1.2

[Referensi O02 V1.1](docs/design/o02-kelola-penawaran-v1.1.png) menetapkan komposisi daftar, statistik, dan penekanan foto. V1.2 memakai sidebar dan header pemilik, empat statistik O01, tab status bergaris bawah, pencarian nama atau lokasi, filter yang dapat dibuka, dan urutan Terbaru/Terlama. Toolbar menempatkan pemilih Grid/Tabel dan Tambah Penawaran di kanan tepat sebelum hasil, di bawah kartu Perlu Revisi.

Grid menampilkan foto utama privat, kategori, status, judul, lokasi, harga, dan spesifikasi kamar yang tercatat. Tabel menyusun data menjadi baris berlabel pada layar sempit. Pemilih tampilan bertahan dalam sesi. Grid dan tabel berbagi hasil, pagination sembilan penawaran, serta menu aksi yang membuka detail baca saja. Pengajuan yang menunggu pemeriksaan diberi penanda terkunci di menu. Aksi tambah dan ubah membuka O03. Aksi O04 tetap menunggu modulnya. Tautan Lihat Semua dari O01 dan menu Kelola Penawaran membuka O02.

### O02 V1.3 — Kartu sebagai filter status

Empat kartu statistik menggantikan tab status. Total Properti memilih semua status. Kartu terpilih memakai garis tepi dan latar lembut sesuai warna status serta `aria-pressed`. Filter lanjutan menyediakan semua status termasuk Draf dan berbagi pilihan yang sama dengan kartu. Perubahan status kembali ke halaman pertama sambil mempertahankan filter lain. O01 tetap memakai kartu statistik baca saja.

Toolbar mempertahankan posisi Tambah Penawaran di kanan. Tombol memakai warna cokelat solid, ikon plus, dan radius yang selaras dengan kontrol lainnya. Pemilih tampilan aktif memakai warna cokelat solid dan ikon putih pada kedua tema.

## O03 — Property Editor Pemilik V1.0

[Referensi O03 V1.0](docs/design/o03-property-editor-v1.0.png) menetapkan judul tambah/ubah, lima tab, dan toolbar bawah. O03 memakai layout pemilik, Light Theme V2.0, Neutral Dark, serta satu kolom editor penuh. Instruksi singkat berada di bagian terkait. Harga dan periode sejajar pada layar lebar, pilihan ketersediaan berada di bawahnya, dan identitas yang terkait dengan akun tampil sebagai informasi baca saja.

Informasi Umum, Lokasi, Spesifikasi & Fasilitas, Foto Properti, serta Persetujuan & Pengajuan berbagi isi dan aturan validasi A04. Tab dan tombol Sebelumnya/Selanjutnya mempertahankan isian, sedangkan penyimpanan mengarahkan fokus ke bagian kesalahan pertama. Foto utama mengikuti urutan unggahan dan dapat dipindah. Saat mengubah penawaran revisi, alasan admin tampil di atas editor. Simpan Draf tersedia pada penawaran baru dan draf. Penawaran revisi atau terbit hanya disimpan saat diajukan, supaya versi sebelumnya tidak berubah selama form diisi. Koordinat baru tetap privat sampai admin mencatat persetujuannya.

O01 dan O02 membuka Tambah/Ubah, dengan O02 mempertahankan posisi tombol tambah di kanan toolbar. Pending hanya dapat dibaca. Pemilik mengonfirmasi izin informasi dan nomor WhatsApp pada tab terakhir. Ajukan Pemeriksaan mengirim penawaran ke antrean A03.

### O03 V1.1 — Panduan Pengisian

Panel panduan mengikuti tab aktif. Pada desktop, editor dan panduan memakai proporsi 70:30, dengan panduan tetap terjangkau di kanan saat menggulir. Pada seluler, panduan berada di atas form dan tertutup saat halaman dibuka. Isinya merangkum aturan harga, lokasi, spesifikasi, foto, persetujuan, dan pemeriksaan sesuai tab. Panel memakai token Light Theme V2.0 dan Neutral Dark.
