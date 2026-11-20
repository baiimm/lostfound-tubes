@php
    $claimBadge = [
        'menunggu' => ['badge-yellow', 'Menunggu verifikasi'],
        'disetujui' => ['badge-green', 'Disetujui'],
        'ditolak' => ['badge-red', 'Ditolak'],
    ];
    [$kelasKlaim, $teksKlaim] = $claimBadge[$status];
@endphp
<span class="badge {{ $kelasKlaim }}">{{ $teksKlaim }}</span>