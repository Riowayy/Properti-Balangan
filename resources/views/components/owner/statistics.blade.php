@props(['stats', 'status' => null])

@php($tag = $status === null ? 'dl' : 'div')

<{{ $tag }} class="owner-stats" aria-label="{{ $status === null ? 'Statistik penawaran' : 'Filter statistik penawaran' }}"
    @if ($status !== null) role="group" @endif>
    @foreach ([
        '' => ['Total Properti', 'o-home', 'Seluruh penawaran Anda', 'total'],
        'published' => ['Dipublikasikan', 'o-check-circle', 'Berstatus terbit', 'live'],
        'pending' => ['Menunggu Pemeriksaan', 'o-clock', 'Dalam antrean admin', 'waiting'],
        'revision_required' => ['Perlu Revisi', 'o-pencil-square', 'Perlu ditindaklanjuti', 'revision'],
    ] as $key => [$label, $icon, $description, $tone])
        <x-owner.stat :$label :$icon :$description :$tone :value="$stats[$label]"
            :filter="$status === null ? null : $key" :active="$status === $key" />
    @endforeach
</{{ $tag }}>
