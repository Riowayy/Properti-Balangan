<div class="a02-page a05-page">
    <div class="a02-heading">
        <div class="a05-identity admin-intro">
            <x-button icon="o-arrow-left" aria-label="Kembali ke Kelola Pemilik" class="a04-secondary btn-square"
                :link="route('admin.owners.index')" wire:navigate />
            <h1>Detail Pemilik</h1>
        </div>
        <x-button label="Edit Data" icon="o-pencil-square" class="a04-secondary" wire:click="startEditing" />
    </div>

    @if ($notice)
        <p class="a02-notice" role="status">{{ $notice }}</p>
    @endif

    <section class="admin-panel a05-profile" aria-labelledby="owner-name">
        <div class="a05-profile-name a05-identity">
            <x-admin.owner-avatar :$owner large />
            <div class="min-w-0">
                <h2 id="owner-name">{{ $owner->name }}</h2>
                <x-admin.owner-status :$owner />
            </div>
        </div>
        <dl class="a05-contact">
            <div><dt><x-icon name="o-envelope" /> Email</dt><dd>{{ $owner->contactEmail() ?? 'Belum dicatat' }}</dd></div>
            <div><dt><x-icon name="o-chat-bubble-left" /> WhatsApp</dt><dd>{{ $owner->whatsapp_number }}</dd></div>
            <div><dt><x-icon name="o-calendar-days" /> Terdaftar sejak</dt><dd>{{ $owner->created_at?->locale('id')->translatedFormat('j F Y') ?? '—' }}</dd></div>
        </dl>
    </section>

    <div class="a05-workspace">
        <section class="admin-panel a05-work">
            <div class="a04-tabs a05-tabs" role="tablist" aria-label="Ruang kerja pemilik" x-data
                @keydown.arrow-left.prevent="$el.querySelector('[aria-selected=false]').focus(); $el.querySelector('[aria-selected=false]').click()"
                @keydown.arrow-right.prevent="$el.querySelector('[aria-selected=false]').focus(); $el.querySelector('[aria-selected=false]').click()">
                @foreach (['properties' => ['Daftar Properti', 'o-home'], 'account' => ['Pengaturan Akun', 'o-user-circle']] as $key => [$label, $icon])
                    <button type="button" class="btn btn-ghost" role="tab" id="owner-tab-{{ $key }}" wire:key="owner-tab-{{ $key }}"
                        aria-selected="{{ $tab === $key ? 'true' : 'false' }}" tabindex="{{ $tab === $key ? '0' : '-1' }}"
                        aria-controls="owner-panel-{{ $key }}" wire:click="selectTab('{{ $key }}')">
                        <span class="block"><x-icon :name="$icon" /></span>
                        <span>{{ $label }}</span>
                    </button>
                @endforeach
            </div>

            <div role="tabpanel" id="owner-panel-properties" aria-labelledby="owner-tab-properties" @if ($tab !== 'properties') hidden @endif>
                @if ($properties?->isEmpty())
                    <p class="admin-empty">Pemilik belum memiliki penawaran properti.</p>
                @elseif ($properties)
                    <ul aria-label="Penawaran pemilik" class="a05-properties">
                        @foreach ($properties as $property)
                            <li wire:key="owner-property-{{ $property->id }}">
                                <a class="a05-property-row" href="{{ route('admin.properties.edit', $property) }}" wire:navigate>
                                    <x-admin.property-thumbnail :$property />
                                    <span class="min-w-0">
                                        <strong>{{ $property->title ?? 'Draft tanpa judul' }}</strong>
                                        <small class="admin-muted block">{{ $property->village?->district?->name ?? 'Lokasi belum diisi' }}</small>
                                        <span class="text-sm"><x-admin.property-price :$property /></span>
                                    </span>
                                    <span class="a05-property-status">
                                        <x-admin.property-status :status="$property->publication_status" />
                                        <x-admin.property-status :status="$property->availability_status" />
                                    </span>
                                    <x-icon name="o-chevron-right" class="size-4" />
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    {{ $properties->links() }}
                @endif
            </div>

            <div role="tabpanel" id="owner-panel-account" aria-labelledby="owner-tab-account" @if ($tab !== 'account') hidden @endif>
                @if ($tab === 'account')
                    <div class="a05-account-panel">
                        <h3 class="font-semibold text-base">Akses akun</h3>
                        @if ($owner->user)
                            <p class="admin-muted break-all">{{ $owner->user->email }}</p>
                            <div class="a05-action-row">
                                <div>
                                    <strong>{{ $owner->user->is_active ? 'Akun aktif' : 'Akun nonaktif' }}</strong>
                                    <p class="admin-muted">Penonaktifan mengakhiri sesi login pemilik.</p>
                                </div>
                                @if ($owner->user->is_active)
                                    <x-button label="Nonaktifkan Akun" class="a04-secondary a05-danger"
                                        wire:confirm="Nonaktifkan akun dan akhiri sesi pemilik?" wire:click="setAccountActive(false)" spinner="setAccountActive" />
                                @else
                                    <x-button label="Aktifkan Akun" class="a02-primary" wire:click="setAccountActive(true)" spinner="setAccountActive" />
                                @endif
                            </div>
                            @if ($owner->user->is_active)
                                <div class="a05-action-row">
                                    <div><strong>Kata sandi</strong><p class="admin-muted">Kirim tautan sekali pakai untuk mengatur ulang kata sandi.</p></div>
                                    <x-button label="Reset Kata Sandi" class="a04-secondary" wire:click="sendPasswordLink(true)" spinner="sendPasswordLink" />
                                </div>
                                <div class="a05-action-row">
                                    <div><strong>Email akun</strong><p class="admin-muted">Kirim kembali pemberitahuan dan tautan pengaturan akun.</p></div>
                                    <x-button label="Kirim Ulang Email" class="a04-secondary" wire:click="sendPasswordLink(false)" spinner="sendPasswordLink" />
                                </div>
                            @endif
                        @else
                            <p class="admin-muted mb-4">Pemilik ini belum memiliki akses login.</p>
                            <x-button label="Buat Akun Pemilik" icon="o-user-plus" class="a02-primary" wire:click="startCreatingAccount" />
                        @endif
                    </div>
                @endif
            </div>
        </section>

        <aside class="admin-panel a05-summary" aria-label="Ringkasan properti">
            <h3 class="font-semibold text-base"><x-icon name="o-home" /> Ringkasan Properti</h3>
            <dl>
                @foreach (['Total Properti' => $owner->properties_count, 'Tampil Publik' => $owner->public_count, 'Tersewa' => $owner->rented_count, 'Draft' => $owner->draft_count] as $label => $value)
                    <div><dt>{{ $label }}</dt><dd>{{ $value }}</dd></div>
                @endforeach
            </dl>
        </aside>
    </div>

    <x-modal wire:model="editing" title="Edit Data Pemilik" aria-label="Edit Data Pemilik" box-class="a05-modal" separator>
        <form wire:submit="saveContact" class="space-y-4">
            <x-admin.owner-contact-fields :account="$owner->user !== null" />
            <div x-data x-show="$wire.whatsapp_number !== @js($owner->whatsapp_number)" x-cloak class="a05-account-choice">
                <x-checkbox label="Pemilik sudah mengonfirmasi nomor baru" wire:model="confirmedNumber" />
                <p class="admin-muted text-sm">Izin WhatsApp lama dicabut. Penawaran perlu persetujuan untuk nomor baru agar tampil kembali.</p>
            </div>
            <div class="a05-form-actions">
                <x-button label="Batal" class="a04-secondary" wire:click="$set('editing', false)" />
                <x-button label="Simpan Perubahan" type="submit" class="a02-primary" spinner="saveContact" />
            </div>
        </form>
    </x-modal>

    <x-modal wire:model="creating" title="Buat Akun Pemilik" aria-label="Buat Akun Pemilik" box-class="a05-modal" separator>
        <form wire:submit="createAccount" class="space-y-4">
            <x-admin.input label="Email akun" wire:model="email" type="email" maxlength="255" required />
            <p class="admin-muted text-sm">Tautan pengaturan kata sandi dikirim ke email ini.</p>
            <div class="a05-form-actions">
                <x-button label="Batal" class="a04-secondary" wire:click="$set('creating', false)" />
                <x-button label="Buat Akun" type="submit" class="a02-primary" spinner="createAccount" />
            </div>
        </form>
    </x-modal>
</div>
