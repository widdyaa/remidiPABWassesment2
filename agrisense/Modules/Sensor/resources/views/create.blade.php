@extends('layouts.main')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h2 class="h5 mb-3">Tambah Sensor</h2>

        <form action="{{ route('sensors.store') }}" method="POST" class="form-loading">
            @csrf
            @include('sensor::_form')

            <a href="{{ route('sensors.index') }}" class="btn btn-secondary">Kembali</a>
            <button type="submit" class="btn btn-success">Simpan</button>
        </form>
    </div>
</div>
@endsection