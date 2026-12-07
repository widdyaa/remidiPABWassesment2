@extends('layouts.main')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h5 mb-0">Daftar Sensor</h2>

            @if (auth()->user()->role === 'admin')
                <a href="{{ route('sensors.create') }}" class="btn btn-success">
                    + Tambah Sensor
                </a>
            @endif
        </div>

        {{-- form pencarian --}}
        <form action="{{ route('sensors.index') }}" method="GET" class="row g-2 mb-3">
            <div class="col-12 col-md-6">
                <input type="text" name="q" value="{{ $keyword }}" class="form-control"
                    placeholder="Cari nama, jenis, atau lokasi lahan...">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-outline-success">Cari</button>
                @if ($keyword)
                    <a href="{{ route('sensors.index') }}" class="btn btn-outline-secondary">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        <th>Nama Sensor</th>
                        <th>Jenis</th>
                        <th>Lokasi Lahan</th>
                        <th>Ambang Batas</th>
                        <th>Deskripsi</th>
                        @if (auth()->user()->role === 'admin')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($sensors as $sensor)
                        <tr>
                            <td>{{ $sensors->firstItem() + $loop->index }}</td>
                            <td>{{ $sensor->nama_sensor }}</td>
                            <td>{{ $sensor->jenis_sensor }}</td>
                            <td>{{ $sensor->lokasi_lahan }}</td>
                            <td>{{ $sensor->ambang_batas ?? '-' }}</td>
                            <td>{{ $sensor->deskripsi ?? '-' }}</td>
                            @if (auth()->user()->role === 'admin')
                                <td class="text-nowrap">
                                    <a href="{{ route('sensors.edit', $sensor) }}"
                                        class="btn btn-sm btn-warning">Edit</a>
                                    <button type="button" class="btn btn-sm btn-danger btn-hapus"
                                        data-url="{{ route('sensors.destroy', $sensor) }}"
                                        data-nama="{{ $sensor->nama_sensor }}">
                                        Hapus
                                    </button>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Data sensor tidak ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $sensors->links() }}
    </div>
</div>

{{-- modal konfirmasi hapus --}}
@if (auth()->user()->role === 'admin')
<div class="modal fade" id="modalHapus" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="formHapus" class="modal-content form-loading">
            @csrf
            @method('DELETE')
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                Yakin ingin menghapus sensor <strong id="namaHapus"></strong>?
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger">Ya, Hapus</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    $(function () {
        $('.btn-hapus').on('click', function () {
            $('#formHapus').attr('action', $(this).data('url'));
            $('#namaHapus').text($(this).data('nama'));
            new bootstrap.Modal(document.getElementById('modalHapus')).show();
        });
    });
</script>
@endpush