@extends('layouts.app')

@section('content')
<div class="p-5 mb-4 bg-white rounded-3 shadow-sm text-center">
    <h1 class="display-6 fw-bold">Kehilangan atau menemukan barang di kampus?</h1>
    <p class="lead text-muted">Laporkan, cari, dan klaim barang dalam satu portal.</p>
    @guest
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg">Mulai Sekarang</a>
    @endguest
</div>
@endsection