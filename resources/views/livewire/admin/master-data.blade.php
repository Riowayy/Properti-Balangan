<div class="a02-page a06-page">
    @php
        $categories = $tab === 'categories';
        $label = $categories ? 'Kategori' : 'Fasilitas';
        $editorTitle = ($editingId ? 'Edit ' : 'Tambah ').$label;
    @endphp

    <div class="admin-intro">
        <h1>Kategori &amp; Fasilitas</h1>
        <p class="admin-muted">Kelola pilihan yang digunakan pada penawaran dan filter katalog.</p>
    </div>

    <section class="admin-stat-grid a06-stats" aria-label="Statistik master data">
        <x-stat title="Total Kategori" :value="number_format($stats[0], 0, ',', '.')" icon="o-rectangle-stack" class="admin-stat" />
        <x-stat title="Total Fasilitas" :value="number_format($stats[1], 0, ',', '.')" icon="o-list-bullet" class="admin-stat" />
    </section>

    <div class="a06-tools">
        <div class="a04-tabs a06-tabs" role="tablist" aria-label="Jenis master data" x-data
            @keydown.arrow-left.prevent="$el.querySelector('[aria-selected=false]').focus(); $el.querySelector('[aria-selected=false]').click()"
            @keydown.arrow-right.prevent="$el.querySelector('[aria-selected=false]').focus(); $el.querySelector('[aria-selected=false]').click()">
            @foreach (['categories' => ['Kategori Properti', 'o-rectangle-stack'], 'facilities' => ['Fasilitas Properti', 'o-list-bullet']] as $key => [$tabLabel, $tabIcon])
                <button type="button" class="btn btn-ghost" role="tab" id="a06-tab-{{ $key }}" wire:key="a06-tab-{{ $key }}"
                    aria-selected="{{ $tab === $key ? 'true' : 'false' }}" tabindex="{{ $tab === $key ? '0' : '-1' }}"
                    aria-controls="a06-results" wire:click="selectTab('{{ $key }}')">
                    <span class="block"><x-icon :name="$tabIcon" /></span>
                    <span>{{ $tabLabel }}</span>
                </button>
            @endforeach
        </div>
        <div class="a06-toolbar">
            <form wire:submit="applyFilters" class="a06-filters">
                <x-admin.input :aria-label="'Cari '.strtolower($label)" :placeholder="'Cari '.strtolower($label)"
                    wire:model="search" maxlength="100" icon="o-magnifying-glass" />
                <x-admin.select aria-label="Filter status" wire:model="status" placeholder="Semua status"
                    :options="[['id' => 'active', 'name' => 'Aktif'], ['id' => 'inactive', 'name' => 'Nonaktif']]" />
                <x-button label="Terapkan" type="submit" class="a04-secondary" spinner="applyFilters" />
            </form>
            <x-button :label="'Tambah '.$label" icon="o-plus" class="a02-primary" wire:click="openEditor" />
        </div>
    </div>

    @if ($notice)
        <p class="a02-notice" role="status">{{ $notice }}</p>
    @endif

    <section id="a06-results" aria-labelledby="a06-tab-{{ $tab }}" role="tabpanel">
        @if ($entries->isEmpty())
            <p class="admin-panel admin-empty">Tidak ada {{ strtolower($label) }} yang cocok.</p>
        @else
            <ul class="a06-grid">
                @foreach ($entries as $entry)
                    <li wire:key="a06-{{ $tab }}-{{ $entry->id }}">
                        <x-card :id="'a06-card-'.$tab.'-'.$entry->id" class="admin-panel a06-card" body-class="a06-card-body">
                            @if ($categories)
                                @php($cover = $entry->cover())
                                <div @class(['a06-cover', 'a06-cover-placeholder' => ! $cover])>
                                    @if ($cover)
                                        <img src="{{ asset('images/beranda/'.$cover) }}" loading="lazy" width="550" height="463" alt="">
                                    @else
                                        <x-icon :name="$entry->icon ?? 'o-building-office-2'" class="size-9" aria-hidden="true" />
                                    @endif
                                </div>
                            @endif
                            <div class="a06-card-content">
                                <div class="a06-card-identity">
                                    @if (! $categories || $cover)
                                        <span class="a06-card-icon"><x-icon :name="$entry->icon ?? 'o-check-circle'" class="size-5" aria-hidden="true" /></span>
                                    @endif
                                    <div class="min-w-0">
                                        <h2>{{ $entry->name }}</h2>
                                        <p class="admin-muted">{{ number_format($entry->properties_count, 0, ',', '.') }} properti</p>
                                    </div>
                                </div>
                                <x-badge :value="$entry->is_active ? 'Aktif' : 'Nonaktif'"
                                    :class="'a02-badge '.($entry->is_active ? 'a02-badge-live' : 'a02-badge-neutral')" />
                            </div>
                            <div class="a06-card-actions">
                                <x-button label="Edit" icon="o-pencil-square" class="btn-ghost"
                                    :aria-label="'Edit '.$entry->name" wire:click="openEditor({{ $entry->id }})" />
                                @php($statusLabel = $entry->is_active ? 'Nonaktifkan' : 'Aktifkan')
                                <x-button :label="$statusLabel" class="btn-ghost"
                                    :aria-label="$statusLabel.' '.$entry->name" wire:click="requestStatus({{ $entry->id }})" />
                            </div>
                        </x-card>
                    </li>
                @endforeach
            </ul>
            <div class="a06-pagination">{{ $entries->links(data: ['scrollTo' => '#a06-results']) }}</div>
        @endif
    </section>

    <x-modal wire:model="editing" :title="$editorTitle" :aria-label="$editorTitle" box-class="a05-modal a06-modal" separator>
        <form wire:submit="save" class="space-y-4">
            <x-admin.input :label="'Nama '.$label" wire:model="name" maxlength="100" required />
            <fieldset>
                <legend class="mb-2 font-semibold">Ikon</legend>
                <div class="a06-icon-picker">
                    @foreach ($icons as $value => $iconLabel)
                        <x-admin.editor-choice name="a06-icon" :value="$value" :label="$iconLabel" :icon="$value" wire:model="icon" />
                    @endforeach
                </div>
                @error('icon') <p class="a04-error" role="alert">{{ $message }}</p> @enderror
            </fieldset>
            <div class="a05-form-actions">
                <x-button label="Batal" class="a04-secondary" wire:click="$set('editing', false)" />
                <x-button label="Simpan" class="a02-primary" type="submit" spinner="save" />
            </div>
        </form>
    </x-modal>

    <x-modal wire:model="confirming" title="Ubah Status" aria-label="Ubah Status" box-class="a05-modal a06-modal" separator>
        @if ($target)
            <p><strong>{{ $target->name }}</strong> {{ $target->is_active ? 'akan disembunyikan dari pilihan baru dan filter publik. Relasi penawaran yang sudah ada tetap tersimpan.' : 'akan tersedia kembali pada pilihan penawaran dan filter publik.' }}</p>
            <div class="a05-form-actions mt-4">
                <x-button label="Batal" class="a04-secondary" wire:click="$set('confirming', false)" />
                <x-button :label="$target->is_active ? 'Nonaktifkan' : 'Aktifkan'" class="a02-primary"
                    wire:click="setStatus({{ $target->is_active ? 'false' : 'true' }})" spinner="setStatus" />
            </div>
        @endif
    </x-modal>
</div>
