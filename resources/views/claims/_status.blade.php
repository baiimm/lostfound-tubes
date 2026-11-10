@php
    $claimBadge = [
        'menunggu' => ['warning', 'Menunggu verifikasi'],
        'disetujui' => ['success', 'Disetujui'],
        'ditolak' => ['danger', 'Ditolak'],
    ];
    [$warnaKlaim, $teksKlaim] = $claimBadge[$status];
@endphp
<span class="badge text-bg-{{ $warnaKlaim }}">{{ $teksKlaim }}</span>