@php
    $statusBadge = [
        'hilang' => ['danger', 'Hilang'],
        'ditemukan' => ['success', 'Ditemukan'],
        'proses_klaim' => ['warning', 'Proses klaim'],
        'dikembalikan' => ['secondary', 'Dikembalikan'],
    ];
    [$warnaStatus, $teksStatus] = $statusBadge[$status];
@endphp
<span class="badge text-bg-{{ $warnaStatus }}">{{ $teksStatus }}</span>