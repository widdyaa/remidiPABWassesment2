@extends('layouts.main')

@section('content')
<div class="text-center py-5">
    <h1 class="display-1 fw-bold text-danger">403</h1>
    <h2 class="h4">Akses Ditolak</h2>
    <p class="text-muted">{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses ke halaman ini.' }}</p>
    <a href="{{ url('/dashboard') }}" class="btn btn-success">Kembali ke Dashboard</a>
</div>
@endsection