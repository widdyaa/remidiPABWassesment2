@extends('layouts.main')

@section('content')
<h2 class="h4 mb-3">Dashboard</h2>

@if (auth()->user()->role === 'admin')
    {{-- tampilan admin --}}
    <p class="text-muted">Selamat datang, Admin {{ auth()->user()->name }}.</p>

    <div class="row g-3">
        <div class="col-12 col-md-6">
            <div class="card text-bg-success shadow-sm">
                <div class="card-body">
                    <div>Jumlah Sensor</div>
                    <div class="display-5 fw-bold">{{ $totalSensor }}</div>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-6">
            <div class="card text-bg-primary shadow-sm">
                <div class="card-body">
                    <div>Jumlah Laporan</div>
                    <div class="display-5 fw-bold">{{ $totalLaporan }}</div>
                </div>
            </div>
        </div>
    </div>
@else
    {{-- tampilan petani --}}
    <p class="text-muted">Halo, {{ auth()->user()->name }}. Berikut laporan yang pernah kamu kirim.</p>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped align-middle mb-0">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Sensor</th>
                            <th>Deskripsi</th>
                            <th>Bukti</th>
                            <th>Tanggal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($laporans as $lap)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $lap->sensor->nama_sensor ?? '-' }}</td>
                                <td>{{ $lap->deskripsi_laporan }}</td>
                                <td>
                                    @if ($lap->file_url)
                                        <a href="{{ $lap->file_url }}" target="_blank">Lihat Bukti</a>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $lap->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">Kamu belum mengirim laporan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endif
@endsection