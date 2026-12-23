@props(['stats'])

<dl class="owner-stats" aria-label="Statistik penawaran">
        @foreach ([
            'Total Properti' => ['o-home', 'Seluruh penawaran Anda', 'total'],
            'Dipublikasikan' => ['o-check-circle', 'Berstatus terbit', 'live'],
            'Menunggu Pemeriksaan' => ['o-clock', 'Dalam antrean admin', 'waiting'],
            'Perlu Revisi' => ['o-pencil-square', 'Perlu ditindaklanjuti', 'revision'],
        ] as $label => [$icon, $description, $tone])
            <x-owner.stat :$label :$icon :$description :$tone :value="$stats[$label]" />
        @endforeach
    </dl>
