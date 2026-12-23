<div @class(['a04-page', 'o03-page' => $ownerEditor]) x-data="{
        uploading: false,
        step: ['general', 'location', 'features', 'photos', 'publication'],
        go(offset) {
            const tab = this.step[this.step.indexOf($wire.tab) + offset]
            if (!tab) return
            $wire.tab = tab
            $nextTick(() => document.getElementById('a04-panel-' + tab).focus())
        },
    }"
    x-on:livewire-upload-start="uploading = true" x-on:livewire-upload-finish="uploading = false; $event.target.value = ''"
    x-on:livewire-upload-error="uploading = false; $event.target.value = ''"
    x-on:livewire-upload-cancel="uploading = false; $event.target.value = ''"
    @property-editor-invalid.window="$nextTick(() => $refs.error.focus())"
    x-effect="if ($wire.tab === 'location') $dispatch('property-editor-map')">
    @php
        $tabs = [
            'general' => ['Informasi Umum', 'o-home'],
            'location' => ['Lokasi', 'o-map-pin'],
            'features' => ['Spesifikasi & Fasilitas', 'o-squares-2x2'],
            'photos' => ['Foto Properti', 'o-photo'],
            'publication' => [$ownerEditor ? 'Persetujuan & Pengajuan' : 'Publikasi', 'o-document-text'],
        ];
        $selectedCategory = $categories->firstWhere('id', $form['category']);
        $existing = $this->listing?->images->keyBy('id');
        $firstPhoto = $photos[0] ?? null;
        $photoRoute = $ownerEditor ? 'owner.properties.photo' : 'admin.properties.photo';
    @endphp

    <header class="a04-heading">
        @if ($ownerEditor)
            <div class="admin-intro">
                <button type="button" class="o03-back" wire:click="cancel" :disabled="uploading">
                    <x-icon name="o-arrow-left" class="size-4" /> Kelola Penawaran
                </button>
                <h1>{{ $heading }}</h1>
                <p class="admin-muted">Lengkapi informasi properti sebelum mengajukan pemeriksaan.</p>
            </div>
        @else
        <div class="a04-title admin-intro">
            <x-button icon="o-arrow-left" aria-label="Kembali ke Kelola Penawaran" class="btn-ghost btn-square a04-secondary"
                wire:click="cancel" wire:loading.attr="disabled" x-bind:disabled="uploading" />
            <div>
                <h1>{{ $heading }}</h1>
                <p class="admin-muted">Kelola informasi properti dalam satu tempat.</p>
            </div>
        </div>
        <div class="a04-actions">
            <x-button label="Batal" class="btn-ghost" wire:click="cancel" wire:loading.attr="disabled" x-bind:disabled="uploading" />
            <x-button label="Simpan Draft" class="btn-ghost a04-secondary" wire:click="save(false)"
                wire:loading.attr="disabled" x-bind:disabled="uploading || $el.hasAttribute('data-draft-locked')"
                :data-draft-locked="$draftAllowed ? null : 'true'" :disabled="! $draftAllowed" />
            <x-button label="Publikasikan" class="a02-primary" wire:click="save(true)"
                wire:loading.attr="disabled" x-bind:disabled="uploading" />
        </div>
        @endif
    </header>

    <div class="a04-tabs admin-panel" role="tablist" aria-label="Bagian editor"
        @keydown.left.prevent="($event.target.previousElementSibling ?? $el.lastElementChild).focus()"
        @keydown.right.prevent="($event.target.nextElementSibling ?? $el.firstElementChild).focus()"
        @keydown.home.prevent="$el.firstElementChild.focus()" @keydown.end.prevent="$el.lastElementChild.focus()">
        @foreach ($tabs as $key => [$label, $icon])
            <button type="button" role="tab" id="a04-tab-{{ $key }}" aria-controls="a04-panel-{{ $key }}"
                class="btn btn-ghost a02-tab" :aria-selected="$wire.tab === '{{ $key }}'"
                :tabindex="$wire.tab === '{{ $key }}' ? 0 : -1" @click="$wire.tab = '{{ $key }}'"
                @if ($ownerEditor)
                    x-effect="if ($wire.tab === '{{ $key }}') $el.scrollIntoView({ block: 'nearest', inline: 'nearest' })"
                @endif>
                <x-icon :name="$icon" class="size-5 shrink-0" aria-hidden="true" />
                {{ $label }}
            </button>
        @endforeach
    </div>

    <div x-ref="error" tabindex="-1" @class(['hidden' => ! $errors->any() || $ownerOpen])>
        @error('editor') <p class="a04-error" role="alert">{{ $message }}</p> @enderror
        @if ($errors->any() && ! $errors->has('editor') && ! $ownerOpen)
            <p class="a04-error" role="alert">Periksa isian yang ditandai sebelum menyimpan.</p>
        @endif
        <p wire:loading wire:target="save" class="admin-muted" role="status">Menyimpan penawaran…</p>
    </div>

    @if ($reviewNote)
        <div class="a02-notice"><strong>Catatan revisi admin</strong><p class="break-words">{{ $reviewNote }}</p></div>
    @endif

    <div class="a04-layout">
        @if ($ownerEditor)
            <x-owner.editor-guide />
        @endif
        <form class="admin-panel a04-form" @submit.prevent>
            <section id="a04-panel-general" role="tabpanel" aria-labelledby="a04-tab-general" x-show="$wire.tab === 'general'" class="a04-fields" tabindex="-1">
                <div class="a04-section-heading">
                    <span class="a04-heading-icon"><x-icon name="o-home" class="size-6" /></span>
                    <div><h2>Informasi Properti</h2><p class="admin-muted">Informasi utama yang akan ditampilkan pada katalog.</p></div>
                </div>
                <x-admin.input label="Judul penawaran" placeholder="Contoh: Rumah minimalis di Paringin" wire:model="form.title" maxlength="150" required />
                <fieldset>
                    <legend class="a04-legend">Kategori properti <span aria-hidden="true">*</span></legend>
                    <div class="a04-choices">
                        @foreach ($categories as $category)
                            <x-admin.editor-choice name="category" :value="$category->id" :label="$category->name.($category->is_active ? '' : ' (nonaktif)')"
                                :icon="$category->icon ?? 'o-building-office-2'" wire:model.live="form.category" />
                        @endforeach
                    </div>
                    @error('form.category') <p class="a04-error" role="alert">{{ $message }}</p> @enderror
                </fieldset>
                <x-admin.textarea label="Deskripsi properti" wire:model="form.description" rows="3" maxlength="10000"
                    placeholder="Tuliskan informasi yang membantu calon penyewa memahami properti." required />
                <div class="a04-two a04-section o03-pricing">
                    <div class="a04-fields o03-rent">
                        <h3><x-icon name="o-wallet" class="size-5" /> Harga & Periode Sewa</h3>
                        <x-admin.input label="Harga sewa" prefix="Rp" wire:model="form.price" inputmode="numeric" maxlength="15" required />
                        @if ($ownerEditor)
                            <x-admin.select label="Periode sewa" placeholder="Pilih periode" wire:model="form.period"
                                :options="[['id' => 'monthly', 'name' => 'Bulanan'], ['id' => 'yearly', 'name' => 'Tahunan']]" required />
                        @else
                        <fieldset>
                            <legend class="a04-legend">Periode sewa <span aria-hidden="true">*</span></legend>
                            <div class="a04-two">
                                <x-admin.editor-choice name="period" value="monthly" label="Bulanan" icon="o-calendar" wire:model="form.period" />
                                <x-admin.editor-choice name="period" value="yearly" label="Tahunan" icon="o-calendar-days" wire:model="form.period" />
                            </div>
                            @error('form.period') <p class="a04-error" role="alert">{{ $message }}</p> @enderror
                        </fieldset>
                        @endif
                    </div>
                    <fieldset class="o03-availability">
                        <legend class="a04-legend"><x-icon name="o-key" class="size-5" /> Ketersediaan <span aria-hidden="true">*</span></legend>
                        <div class="a04-fields">
                            <x-admin.editor-choice name="availability" value="available" label="Tersedia" icon="o-key" wire:model="form.availability" />
                            <x-admin.editor-choice name="availability" value="rented" label="Tersewa" icon="o-lock-closed" wire:model="form.availability" />
                        </div>
                        @error('form.availability') <p class="a04-error" role="alert">{{ $message }}</p> @enderror
                    </fieldset>
                </div>
                @if ($ownerEditor)
                    <p class="o03-identity admin-muted"><x-icon name="o-user" class="size-4 shrink-0" aria-hidden="true" />
                        Pemilik: {{ auth()->user()->propertyOwner->name }} · {{ $ownerNumber }}
                    </p>
                @else
                <div class="a04-section">
                    <h3><x-icon name="o-users" class="size-5" /> Informasi Pemilik</h3>
                    <div class="a04-owner">
                        <x-admin.select searchable label="Pemilik properti" placeholder="Pilih pemilik" :options="$owners" wire:model.live="form.owner" required />
                        <x-button label="Tambah pemilik baru" icon="o-plus" class="btn-ghost a04-secondary"
                            @click="$wire.ownerOpen = true" />
                    </div>
                </div>
                @endif
            </section>

            <section id="a04-panel-location" role="tabpanel" aria-labelledby="a04-tab-location" x-show="$wire.tab === 'location'" x-cloak class="a04-fields" tabindex="-1">
                <div class="a04-section-heading">
                    <span class="a04-heading-icon"><x-icon name="o-map-pin" class="size-6" /></span>
                    <div><h2>Lokasi Properti</h2><p class="admin-muted">Pilih wilayah dan isi alamat lengkap.</p></div>
                </div>
                <div class="a04-two">
                    <x-admin.select searchable label="Kecamatan" placeholder="Pilih kecamatan" :options="$districts" wire:model.live="form.district" required />
                    <div wire:key="a04-village-{{ $form['district'] }}">
                        <x-admin.select searchable label="Desa/kelurahan" placeholder="Pilih desa atau kelurahan" :options="$this->villages"
                            wire:model="form.village" :disabled="! $form['district']" required />
                    </div>
                </div>
                <x-admin.textarea label="Alamat lengkap" wire:model="form.address" rows="3" maxlength="5000" required />
                <div class="a04-section a04-fields" data-location-editor>
                    <h3>Titik lokasi <span class="admin-muted font-normal">(opsional)</span></h3>
                    <p class="admin-muted">Pilih titik yang diberikan pemilik lewat peta atau masukkan koordinatnya.</p>
                    <div wire:ignore data-map-editor data-maptiler-key=""
                        data-boundary-url="{{ asset('geo/balangan/regency.geojson') }}?v={{ filemtime(public_path('geo/balangan/regency.geojson')) }}">
                        <div data-property-map class="a04-map" aria-label="Peta pilih titik lokasi"></div>
                        <p data-map-status class="admin-muted" role="status" hidden></p>
                    </div>
                    <div class="a04-two" @input="$wire.form.location = { allowed: false, at: '', note: '' }">
                        <x-admin.input label="Lintang" data-coordinate="latitude" wire:model="form.latitude" inputmode="decimal" />
                        <x-admin.input label="Bujur" data-coordinate="longitude" wire:model="form.longitude" inputmode="decimal" />
                    </div>
                    @if ($ownerEditor)
                        <p class="admin-muted">Titik baru ditampilkan setelah admin mencatat persetujuan untuk koordinat tersebut.</p>
                    @else
                    <x-admin.editor-consent kind="location" label="Persetujuan koordinat"
                        description="Titik hanya ditampilkan kepada publik untuk pasangan koordinat yang disetujui pemilik." />
                    @endif
                </div>
            </section>

            <section id="a04-panel-features" role="tabpanel" aria-labelledby="a04-tab-features" x-show="$wire.tab === 'features'" x-cloak class="a04-fields" tabindex="-1">
                <div class="a04-section-heading">
                    <span class="a04-heading-icon"><x-icon name="o-squares-2x2" class="size-6" /></span>
                    <div><h2>Spesifikasi & Fasilitas</h2><p class="admin-muted">Isi spesifikasi yang tersedia dan pilih fasilitas properti.</p></div>
                </div>
                @if ($selectedCategory?->supportsRooms())
                    <div class="a04-two">
                        <x-admin.input type="number" label="Kamar tidur" wire:model="form.bedrooms" min="0" max="65535" />
                        <x-admin.input type="number" label="Kamar mandi" wire:model="form.bathrooms" min="0" max="65535" />
                    </div>
                @elseif (! $selectedCategory)
                    <p class="admin-muted">Pilih kategori pada Informasi Umum untuk menentukan spesifikasi kamar.</p>
                @endif
                <fieldset>
                    <legend class="a04-legend">Fasilitas properti</legend>
                    <div class="a04-choices">
                        @foreach ($facilities as $facility)
                            <x-admin.editor-choice type="checkbox" :value="$facility->id" :label="$facility->name"
                                :icon="$facility->icon ?? 'o-check-circle'" wire:model="form.facilities" />
                        @endforeach
                    </div>
                    @error('form.facilities') <p class="a04-error" role="alert">{{ $message }}</p> @enderror
                    @if ($historicalFacilities->isNotEmpty())
                        <p class="admin-muted mt-2">Fasilitas nonaktif yang tetap tercatat: {{ $historicalFacilities->pluck('name')->implode(', ') }}.</p>
                    @endif
                </fieldset>
            </section>

            <section id="a04-panel-photos" role="tabpanel" aria-labelledby="a04-tab-photos" x-show="$wire.tab === 'photos'" x-cloak class="a04-fields" tabindex="-1">
                <div class="a04-section-heading">
                    <span class="a04-heading-icon"><x-icon name="o-photo" class="size-6" /></span>
                    <div><h2>Foto Properti</h2><p class="admin-muted">Foto pada posisi pertama menjadi foto utama.</p></div>
                </div>
                <div class="a04-upload">
                    <x-icon name="o-cloud-arrow-up" class="size-7 a04-accent" aria-hidden="true" />
                    <div>
                        <x-file label="Unggah foto" wire:model="uploads" multiple accept="image/jpeg,image/png,image/webp"
                            :disabled="count($photos) >= $photoLimit" aria-describedby="a04-upload-info" omit-error />
                    </div>
                    <p id="a04-upload-info" class="admin-muted">{{ count($photos) }}/{{ $photoLimit }} foto · JPEG, PNG, atau WebP · 2 MB per foto</p>
                    <p x-show="uploading" role="status" class="admin-muted">Mengunggah foto…</p>
                    @error('uploads') <p class="a04-error" role="alert">Unggahan gagal. Pilih maksimal {{ $photoLimit - count($photos) }} foto yang sesuai.</p> @enderror
                    @error('uploads.*') <p class="a04-error" role="alert">{{ $message }}</p> @enderror
                    @error('photos') <p class="a04-error" role="alert">{{ $message }}</p> @enderror
                </div>
                @if ($photos)
                    <ol class="a04-photos">
                        @foreach ($photos as $index => $photo)
                            <li wire:key="a04-photo-{{ is_int($photo) ? $photo : $photo->getFilename() }}">
                                <img src="{{ is_int($photo) ? route($photoRoute, [$propertyId, $photo]) : $photo->temporaryUrl() }}"
                                    loading="lazy" alt="Foto properti {{ $index + 1 }}" width="320" height="180">
                                <div class="a04-photo-actions">
                                    <span class="admin-muted">{{ $index === 0 ? 'Foto utama' : 'Foto '.($index + 1) }}</span>
                                    <div>
                                        <x-button icon="o-chevron-left" class="btn-ghost btn-square" :aria-label="'Majukan foto '.($index + 1)"
                                            wire:click="movePhoto({{ $index }}, -1)" :disabled="$loop->first" />
                                        <x-button icon="o-chevron-right" class="btn-ghost btn-square" :aria-label="'Mundurkan foto '.($index + 1)"
                                            wire:click="movePhoto({{ $index }}, 1)" :disabled="$loop->last" />
                                        <x-button icon="o-trash" class="btn-ghost btn-square a02-danger-text" :aria-label="'Hapus foto '.($index + 1)"
                                            wire:click="removePhoto({{ $index }})" />
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @else
                    <p class="admin-empty">Belum ada foto. Unggah foto untuk menyiapkan penawaran publik.</p>
                @endif
            </section>

            <section id="a04-panel-publication" role="tabpanel" aria-labelledby="a04-tab-publication" x-show="$wire.tab === 'publication'" x-cloak class="a04-fields" tabindex="-1">
                <div class="a04-section-heading">
                    <span class="a04-heading-icon"><x-icon name="o-document-text" class="size-6" /></span>
                    <div><h2>{{ $tabs['publication'][0] }}</h2><p class="admin-muted">{{ $ownerEditor ? 'Konfirmasikan izin Anda sebelum mengirim penawaran ke admin.' : 'Catat waktu dan sumber persetujuan yang diberikan pemilik.' }}</p></div>
                </div>
                <x-admin.editor-consent kind="publication" label="Persetujuan informasi properti"
                    :self-consent="$ownerEditor" description="Informasi, foto, dan alamat penawaran dapat ditampilkan setelah disetujui admin." />
                <x-admin.editor-consent kind="whatsapp" label="Persetujuan WhatsApp" :self-consent="$ownerEditor"
                    :description="$ownerNumber ? 'Nomor yang disetujui: '.$ownerNumber.'.' : 'Pilih pemilik untuk menampilkan nomor yang akan disetujui.'" />
                <p class="admin-muted">{{ $ownerEditor ? 'Setelah diajukan, penawaran disembunyikan sampai admin menyetujuinya.' : 'Penawaran terbit tampil di situs publik selama berstatus Tersedia dan kedua persetujuan masih berlaku.' }}</p>
            </section>
        </form>

        @unless ($ownerEditor)
        <aside class="admin-panel a04-guide" aria-labelledby="a04-guide-title">
            @if (is_int($firstPhoto) && $existing?->has($firstPhoto))
                <img src="{{ route('admin.properties.photo', [$propertyId, $firstPhoto]) }}" alt="Foto utama penawaran" width="320" height="180" loading="lazy">
            @endif
            <h2 id="a04-guide-title"><x-icon name="o-information-circle" class="size-5 a04-accent" /> Panduan Pengisian</h2>
            <ul>
                <li>Isi judul, kategori, deskripsi, harga, dan pemilik.</li>
                <li>Pilih wilayah sesuai alamat properti.</li>
                <li>Unggah minimal satu foto sebelum publikasi.</li>
                <li>Catat persetujuan asli dari pemilik.</li>
            </ul>
            <p class="a04-guide-note">Kolom bertanda * wajib untuk publikasi. Draft dapat disimpan sambil melengkapi data.</p>
            @if ($this->listing?->publication_status === \App\Enums\PublicationStatus::Published)
                <p class="admin-muted">Simpan Draft akan menyembunyikan penawaran dari situs publik.</p>
            @elseif (! $draftAllowed)
                <p class="admin-muted">Pengajuan dalam pemeriksaan atau revisi dapat diterbitkan setelah pemeriksaan selesai.</p>
            @endif
        </aside>
        @endunless
    </div>

    @if ($ownerEditor)
        <footer class="o03-actions">
            <x-button label="Batal" class="a04-secondary" wire:click="cancel"
                wire:loading.attr="disabled" x-bind:disabled="uploading" />
            <div class="o03-step-actions">
                <x-button label="Sebelumnya" icon="o-chevron-left" class="a04-secondary"
                    x-show="$wire.tab !== 'general'" x-cloak @click="go(-1)" />
                @if ($draftAllowed)
                    <x-button label="Simpan Draf" icon="o-document-arrow-down" class="a04-secondary"
                        wire:click="save(false)" wire:loading.attr="disabled" x-bind:disabled="uploading" />
                @endif
                <x-button label="Selanjutnya" icon-right="o-arrow-right" class="a02-primary"
                    x-show="$wire.tab !== 'publication'" @click="go(1)" />
                <x-button label="Ajukan Pemeriksaan" icon-right="o-paper-airplane" class="a02-primary"
                    x-show="$wire.tab === 'publication'" x-cloak wire:click="save(true)"
                    wire:loading.attr="disabled" x-bind:disabled="uploading" />
            </div>
        </footer>
    @endif

    <x-modal wire:model="cancelOpen" title="Tinggalkan editor?" aria-label="Konfirmasi batal">
        <p>Perubahan penawaran belum disimpan dan akan dibuang.</p>
        <x-slot:actions>
            <x-button label="Lanjutkan Edit" class="btn-ghost" @click="$wire.cancelOpen = false" />
            <x-button label="Buang Perubahan" class="a02-danger" wire:click="discard" />
        </x-slot:actions>
    </x-modal>

    @unless ($ownerEditor)
    <x-modal wire:model="ownerOpen" title="Tambah Pemilik" aria-label="Tambah Pemilik">
        <form wire:submit="addOwner" id="a04-owner-form" class="a04-fields">
            <x-admin.input label="Nama lengkap" wire:model="newOwner.name" error-field="name" maxlength="150" required />
            <x-admin.input label="Nomor WhatsApp" wire:model="newOwner.whatsapp_number" inputmode="tel" maxlength="15"
                error-field="whatsapp_number" placeholder="628123456789" required />
            <p class="admin-muted">Identitas pemilik disimpan terpisah dari penawaran. Akses akun dapat ditambahkan kemudian.</p>
        </form>
        <x-slot:actions>
            <x-button label="Batal" class="btn-ghost" @click="$wire.ownerOpen = false" />
            <x-button label="Simpan Pemilik" class="a02-primary" type="submit" form="a04-owner-form" spinner="addOwner" />
        </x-slot:actions>
    </x-modal>
    @endunless
</div>
