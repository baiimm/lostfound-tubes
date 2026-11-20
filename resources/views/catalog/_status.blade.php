@php
    $statusBadge = [
        'hilang' => ['badge-red', 'Hilang'],
        'ditemukan' => ['badge-green', 'Ditemukan'],
        'proses_klaim' => ['badge-yellow', 'Proses klaim'],
        'dikembalikan' => ['badge-gray', 'Dikembalikan'],
    ];
    [$kelasStatus, $teksStatus] = $statusBadge[$status];
@endphp
<span class="badge {{ $kelasStatus }}">{{ $teksStatus }}</span>