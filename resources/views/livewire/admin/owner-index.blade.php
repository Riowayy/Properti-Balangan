<div class="a02-page a05-page">
    <div class="a02-heading">
        <div class="admin-intro">
            <h1>Kelola Pemilik</h1>
            <p class="admin-muted">Kelola kontak, properti, dan akses akun pemilik.</p>
        </div>
        <x-button label="Tambah Pemilik" icon="o-plus" class="a02-primary" wire:click="startAdding" />
    </div>

    <section class="admin-stat-grid a02-stats a05-stats" aria-label="Statistik pemilik">
        @foreach ($stats as $label => $value)
            <x-stat :title="$label" :value="number_format($value, 0, ',', '.')"
                :icon="['o-users', 'o-user-plus', 'o-user-minus'][$loop->index]" class="admin-stat" />
        @endforeach
    </section>

    @if ($notice)
        <p class="a02-notice" role="status">{{ $notice }}</p>
    @endif

    <x-card class="admin-panel a05-list">
        <div class="a05-list-heading">
            <h2 class="font-semibold text-base">Daftar Pemilik</h2>
            <form wire:submit="applyFilters" class="a05-filters">
                <x-admin.input aria-label="Cari pemilik" placeholder="Nama, email, atau WhatsApp"
                    icon="o-magnifying-glass" wire:model="search" maxlength="100" />
                <x-admin.select aria-label="Status akun" placeholder="Semua status" wire:model="status"
                    :options="collect(\App\Livewire\Admin\OwnerIndex::STATUSES)->map(fn ($name, $id) => compact('id', 'name'))->values()->all()" />
                <x-button label="Terapkan" type="submit" class="a04-secondary" spinner="applyFilters" />
            </form>
        </div>

        @if ($owners->isEmpty())
            <p class="admin-empty">Tidak ada pemilik yang cocok.</p>
        @else
            <x-table class="a05-table" :rows="$owners" :headers="[
                ['key' => 'name', 'label' => 'Pemilik'],
                ['key' => 'whatsapp_number', 'label' => 'WhatsApp'],
                ['key' => 'properties_count', 'label' => 'Properti'],
                ['key' => 'status', 'label' => 'Status akun'],
                ['key' => 'detail', 'label' => 'Aksi'],
            ]">
                @scope('cell_name', $owner)
                    <div class="a05-identity">
                        <x-admin.owner-avatar :$owner />
                        <div class="min-w-0">
                            <strong>{{ $owner->name }}</strong>
                            <small class="admin-muted block">{{ $owner->contactEmail() ?? 'Email belum dicatat' }}</small>
                        </div>
                    </div>
                @endscope
                @scope('cell_whatsapp_number', $owner)
                    <span class="tabular-nums">{{ $owner->whatsapp_number }}</span>
                @endscope
                @scope('cell_properties_count', $owner)
                    {{ $owner->properties_count }} <span class="admin-muted">properti</span>
                @endscope
                @scope('cell_status', $owner)
                    <x-admin.owner-status :$owner />
                @endscope
                @scope('cell_detail', $owner)
                    <x-button label="Detail" icon-right="o-chevron-right" class="a04-secondary btn-sm"
                        :aria-label="'Detail '.$owner->name" :link="route('admin.owners.show', $owner)" wire:navigate />
                @endscope
            </x-table>
        @endif

        <div class="a05-results" id="a05-results">
            <p class="admin-muted">
                @if ($owners->count()) {{ $owners->firstItem() }}–{{ $owners->lastItem() }} dari @endif
                {{ $owners->total() }} pemilik
            </p>
            {{ $owners->links(data: ['scrollTo' => '#a05-results']) }}
        </div>
    </x-card>

    <x-modal wire:model="adding" title="Tambah Pemilik" aria-label="Tambah Pemilik" box-class="a05-modal" separator>
        <form wire:submit="saveOwner" class="space-y-4">
            <x-admin.owner-contact-fields :account="$createAccount" />
            <div class="a05-account-choice">
                <x-toggle label="Buat Akun Pemilik" wire:model.live="createAccount" />
                @if ($createAccount)
                    <p class="admin-muted text-sm">Tautan pengaturan kata sandi dikirim ke email akun setelah disimpan.</p>
                @endif
            </div>
            <div class="a05-form-actions">
                <x-button label="Batal" class="a04-secondary" wire:click="$set('adding', false)" />
                <x-button label="Simpan Pemilik" type="submit" class="a02-primary" spinner="saveOwner" />
            </div>
        </form>
    </x-modal>
</div>
