<x-layouts.public title="Panduan">
    @php
        $adminNumber = (string) config('services.admin_whatsapp_number');
        $adminWhatsappUrl = preg_match('/^[1-9][0-9]{7,14}$/', $adminNumber)
            ? 'https://wa.me/'.$adminNumber.'?text='.rawurlencode('halo ka, saya mau promosikan properti saya')
            : null;
        $tenantSteps = [
            ['title' => 'Cari properti', 'description' => 'Buka katalog atau wilayah untuk menemukan properti yang Anda perlukan.', 'icon' => 'o-magnifying-glass'],
            ['title' => 'Sesuaikan filter', 'description' => 'Pilih kategori, kecamatan, desa/kelurahan, periode, dan rentang harga.', 'icon' => 'o-adjustments-horizontal'],
            ['title' => 'Tinjau detail', 'description' => 'Periksa harga, lokasi, foto, fasilitas, dan keterangan penawaran.', 'icon' => 'o-document-magnifying-glass'],
            ['title' => 'Hubungi pemilik', 'description' => 'Gunakan tombol WhatsApp pada detail untuk bertanya langsung kepada pemilik.', 'icon' => 'o-chat-bubble-left-right'],
        ];
        $ownerSteps = [
            ['title' => 'Pilih jalur pengajuan', 'description' => 'Ajukan dengan akun pemilik atau minta bantuan admin.'],
            ['title' => 'Siapkan informasi', 'description' => 'Lengkapi jenis properti, lokasi, alamat, harga, periode, fasilitas, dan foto.'],
            ['title' => 'Tinjauan admin', 'description' => 'Admin meninjau kelengkapan dan kesesuaian informasi yang disampaikan.'],
            ['title' => 'Terbit dan perbarui', 'description' => 'Penawaran dapat terbit setelah disetujui. Setiap perubahan yang diajukan pemilik ditinjau kembali.'],
        ];
        $requirements = [
            ['icon' => 'o-document-text', 'title' => 'Informasi properti', 'text' => 'Untuk rumah, kos, dan ruko, cantumkan jumlah kamar tidur dan kamar mandi jika diketahui. Gunakan 0 jika memang tidak ada. Tanah tidak memerlukan spesifikasi kamar.'],
            ['icon' => 'o-photo', 'title' => 'Foto properti', 'text' => 'Sertakan 1–5 foto JPG, JPEG, PNG, atau WebP dengan ukuran maksimal 2 MB per foto saat diunggah.'],
            ['icon' => 'o-banknotes', 'title' => 'Harga dan periode sewa', 'text' => 'Cantumkan satu harga rupiah bulat dengan periode bulanan atau tahunan.'],
            ['icon' => 'o-map-pin', 'title' => 'Lokasi dan alamat', 'text' => 'Pilih kecamatan dan desa/kelurahan di Balangan, lalu cantumkan alamat lengkap.'],
            ['icon' => 'o-clipboard-document-check', 'title' => 'Persetujuan pemilik', 'text' => 'Berikan persetujuan publikasi penawaran dan penggunaan kontak WhatsApp sebelum penayangan.'],
        ];
        $faqs = [
            ['question' => 'Bagaimana cara mencari properti?', 'answer' => 'Buka katalog atau halaman wilayah, lalu gunakan filter kategori, kecamatan, desa/kelurahan, periode, dan harga. Buka detail penawaran untuk melihat informasi lengkap, lalu hubungi pemilik melalui WhatsApp.'],
            ['question' => 'Bagaimana cara mengajukan properti?', 'answer' => 'Ada dua jalur: masuk dengan akun pemilik yang dibuat oleh admin untuk mengajukan penawaran, atau hubungi admin melalui tombol WhatsApp untuk meminta bantuan pengajuan. Admin meninjau kelengkapan dan kesesuaian informasi sebelum publikasi. Registrasi akun tidak tersedia untuk publik.'],
            ['question' => 'Apakah ada biaya untuk mempromosikan properti?', 'answer' => 'Tanyakan informasi biaya promosi langsung kepada admin melalui WhatsApp sebelum mengajukan penawaran.'],
            ['question' => 'Bagaimana jika ingin memperbarui informasi properti?', 'answer' => 'Sampaikan perubahan melalui akun pemilik atau minta bantuan admin. Perubahan yang diajukan pemilik akan ditinjau admin dan penawaran disembunyikan sementara selama pemeriksaan atau revisi.'],
            ['question' => 'Apakah admin memeriksa legalitas atau kondisi fisik properti?', 'answer' => 'Tinjauan admin berfokus pada kelengkapan dan kesesuaian informasi yang disampaikan. Tinjauan ini bukan pemeriksaan legalitas atau inspeksi fisik properti.'],
        ];
    @endphp

    <div class="guide-page">
        <section class="guide-hero" aria-labelledby="guide-title">
            <div class="guide-container guide-hero-inner">
                <div class="guide-hero-copy">
                    <h1 id="guide-title">Temukan sewa. Ajukan dengan jelas.</h1>
                    <p>Panduan singkat untuk mencari properti, menghubungi pemilik, atau mengajukan penawaran sewa di Balangan.</p>
                    <x-button label="Jelajahi Katalog" icon-right="o-arrow-right" wire:navigate :link="route('catalog.index')" class="home-primary guide-hero-action" />
                </div>
                <div class="guide-hero-image" aria-hidden="true">
                    <img src="{{ asset('images/beranda/kos.webp') }}" alt="" width="549" height="463" fetchpriority="high">
                </div>
            </div>
        </section>

        <div class="guide-container guide-content">
            <section class="guide-tenant" aria-labelledby="guide-tenant-title">
                <div class="guide-section-heading">
                    <div><h2 id="guide-tenant-title">Panduan untuk calon penyewa</h2></div>
                    <p>Ikuti langkah berikut untuk menemukan penawaran dan menghubungi pemilik.</p>
                </div>
                <ol class="guide-step-grid">
                    @foreach ($tenantSteps as $index => $step)
                        <li class="guide-step-card">
                            <span class="guide-step-number">{{ $index + 1 }}</span>
                            <x-icon :name="$step['icon']" aria-hidden="true" />
                            <h3>{{ $step['title'] }}</h3>
                            <p>{{ $step['description'] }}</p>
                        </li>
                    @endforeach
                </ol>
            </section>

            <section class="guide-owner-grid" aria-labelledby="guide-owner-title">
                <div class="guide-owner-panel">
                    <div class="guide-section-heading guide-owner-heading">
                        <h2 id="guide-owner-title">Alur pengajuan pemilik</h2>
                    </div>
                    <div class="guide-paths">
                        <x-card class="guide-path" body-class="guide-icon-copy">
                            <x-icon name="o-user-circle" aria-hidden="true" />
                            <div>
                                <h3>Lewat akun pemilik</h3>
                                <p>Pemilik mengajukan penawaran melalui akun yang dibuat oleh admin.</p>
                            </div>
                        </x-card>
                        <x-card class="guide-path" body-class="guide-icon-copy">
                            <x-public.whatsapp-mark />
                            <div>
                                <h3>Minta bantuan admin</h3>
                                <p>Admin membantu mengajukan penawaran tanpa perlu membuat akun pemilik.</p>
                            </div>
                        </x-card>
                    </div>
                    <ol class="guide-owner-steps" role="list">
                        @foreach ($ownerSteps as $index => $step)
                            <li>
                                <span class="guide-owner-step-mark" aria-hidden="true">{{ $index + 1 }}</span>
                                <div>
                                    <h3>{{ $step['title'] }}</h3>
                                    <p>{{ $step['description'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <aside class="guide-promo" aria-labelledby="guide-promo-title">
                    <x-public.whatsapp-mark class="guide-admin-mark" />
                    <div class="guide-promo-content">
                        <h2 id="guide-promo-title">Ingin mempromosikan properti?</h2>
                        <p>Mulai melalui akun pemilik atau minta bantuan admin untuk menyiapkan pengajuan.</p>
                        @if ($adminWhatsappUrl)
                            <a class="guide-whatsapp-button" href="{{ $adminWhatsappUrl }}" target="_blank" rel="noopener noreferrer">
                                <x-public.whatsapp-mark />
                                <span>Hubungi Admin via WhatsApp</span>
                                <x-icon name="o-arrow-up-right" aria-hidden="true" />
                            </a>
                        @endif
                    </div>
                </aside>
            </section>

            <section class="guide-requirements" aria-labelledby="guide-requirements-title">
                <div class="guide-requirements-heading">
                    <x-icon name="o-clipboard-document-check" aria-hidden="true" />
                    <div><h2 id="guide-requirements-title">Ketentuan pengajuan properti</h2><p>Siapkan informasi berikut sebelum mengajukan.</p></div>
                </div>
                <ul>
                    @foreach ($requirements as $requirement)
                        <li class="guide-icon-copy">
                            <x-icon :name="$requirement['icon']" aria-hidden="true" />
                            <div>
                                <h3>{{ $requirement['title'] }}</h3>
                                <p>{{ $requirement['text'] }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
                <p class="guide-review-note">Admin meninjau kelengkapan dan kesesuaian informasi, bukan legalitas atau kondisi fisik properti.</p>
            </section>

            <section class="guide-faq" aria-labelledby="guide-faq-title">
                <div class="guide-faq-heading">
                    <x-icon name="o-question-mark-circle" aria-hidden="true" />
                    <div><h2 id="guide-faq-title">Pertanyaan yang sering ditanyakan</h2><p>Jawaban ringkas seputar pencarian dan pengajuan properti.</p></div>
                </div>
                <div class="guide-faq-list">
                    @foreach ($faqs as $faq)
                        <x-collapse class="guide-faq-item" collapse-plus-minus>
                            <x-slot:heading>{{ $faq['question'] }}</x-slot:heading>
                            <x-slot:content><p>{{ $faq['answer'] }}</p></x-slot:content>
                        </x-collapse>
                    @endforeach
                </div>
            </section>

            <section class="guide-cta" aria-labelledby="guide-cta-title">
                <div class="guide-cta-copy">
                    <x-icon name="o-magnifying-glass" aria-hidden="true" />
                    <div>
                        <h2 id="guide-cta-title">Siap mencari properti?</h2>
                        <p>Jelajahi rumah, kos, tanah, dan ruko di Kabupaten Balangan.</p>
                    </div>
                </div>
                <x-button label="Mulai Cari Properti" icon-right="o-arrow-right" wire:navigate :link="route('catalog.index')" class="guide-cta-button" />
            </section>
        </div>
    </div>
</x-layouts.public>
