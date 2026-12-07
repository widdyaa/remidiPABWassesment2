@extends('layouts.main')

@section('content')
@php $isAdmin = auth()->user()->role === 'admin'; @endphp

<div class="card shadow-sm">
    <div class="card-body">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
            <h2 class="h5 mb-0">Laporan Kondisi Sensor</h2>

            @if (!$isAdmin)
                <button type="button" class="btn btn-success" id="btnTambah">+ Kirim Laporan</button>
            @endif
        </div>

        <div id="alertAjax"></div>

        <div class="table-responsive">
            <table class="table table-striped table-hover align-middle">
                <thead class="table-success">
                    <tr>
                        <th>No</th>
                        @if ($isAdmin)
                            <th>Pelapor</th>
                        @endif
                        <th>Sensor</th>
                        <th>Deskripsi</th>
                        <th>Bukti</th>
                        <th>Tanggal</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tbodyLaporan">
                    <tr>
                        <td colspan="7" class="text-center text-muted">Memuat data...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- modal tambah / edit laporan --}}
<div class="modal fade" id="modalLaporan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formLaporan" class="modal-content" enctype="multipart/form-data" novalidate>
            <div class="modal-header">
                <h5 class="modal-title" id="judulModal">Kirim Laporan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="laporan_id">

                <div class="mb-3">
                    <label for="sensor_id" class="form-label">Sensor</label>
                    <select name="sensor_id" id="sensor_id" class="form-select">
                        <option value="">-- Pilih sensor --</option>
                        @foreach ($sensors as $s)
                            <option value="{{ $s->id }}">{{ $s->nama_sensor }} ({{ $s->lokasi_lahan }})</option>
                        @endforeach
                    </select>
                    <div class="invalid-feedback" data-field="sensor_id"></div>
                </div>

                <div class="mb-3">
                    <label for="deskripsi_laporan" class="form-label">Deskripsi Kondisi</label>
                    <textarea name="deskripsi_laporan" id="deskripsi_laporan" rows="4" class="form-control"></textarea>
                    <div class="invalid-feedback" data-field="deskripsi_laporan"></div>
                </div>

                <div class="mb-3">
                    <label for="file_bukti" class="form-label">File Bukti (jpg/png/pdf, maks. 2 MB)</label>
                    <input type="file" name="file_bukti" id="file_bukti" class="form-control"
                        accept=".jpg,.jpeg,.png,.pdf">
                    <div class="invalid-feedback" data-field="file_bukti"></div>
                    <small class="text-muted d-none" id="infoFileLama"></small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-success" id="btnSimpan">Simpan</button>
            </div>
        </form>
    </div>
</div>

{{-- modal konfirmasi hapus --}}
<div class="modal fade" id="modalHapusLaporan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Konfirmasi Hapus</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">Yakin ingin menghapus laporan ini?</div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="button" class="btn btn-danger" id="btnKonfirmasiHapus">Ya, Hapus</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        const isAdmin = @json($isAdmin);
        const urlBase = "{{ url('laporan') }}";
        const urlData = "{{ route('laporan.data') }}";

        const modalLaporan = new bootstrap.Modal(document.getElementById('modalLaporan'));
        const modalHapus = new bootstrap.Modal(document.getElementById('modalHapusLaporan'));

        let dataLaporan = [];
        let idHapus = null;

        // token CSRF untuk semua request AJAX
        $.ajaxSetup({
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        });

        // supaya teks dari user tidak dibaca sebagai HTML
        function esc(teks) {
            return $('<div>').text(teks ?? '').html();
        }

        function tampilPesan(pesan, tipe) {
            $('#alertAjax').html(
                '<div class="alert alert-' + tipe + ' alert-dismissible fade show">' +
                esc(pesan) +
                '<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>'
            );
        }

        function bersihkanError() {
            $('#formLaporan .is-invalid').removeClass('is-invalid');
            $('#formLaporan .invalid-feedback').text('');
        }

        // ---------- READ ----------
        function loadData() {
            $.ajax({
                url: urlData,
                type: 'GET',
                dataType: 'json',
                beforeSend: tampilLoading,
                success: function (res) {
                    dataLaporan = res.data;
                    renderTabel();
                },
                error: function () {
                    tampilPesan('Gagal memuat data laporan.', 'danger');
                },
                complete: sembunyiLoading
            });
        }

        function renderTabel() {
            let html = '';

            if (dataLaporan.length === 0) {
                html = '<tr><td colspan="7" class="text-center text-muted">Belum ada laporan.</td></tr>';
            }

            $.each(dataLaporan, function (i, r) {
                html += '<tr>';
                html += '<td>' + (i + 1) + '</td>';

                if (isAdmin) {
                    html += '<td>' + esc(r.user ? r.user.name : '-') + '</td>';
                }

                html += '<td>' + esc(r.sensor ? r.sensor.nama_sensor : '-') + '</td>';
                html += '<td>' + esc(r.deskripsi_laporan) + '</td>';

                if (r.file_url) {
                    html += '<td><a href="' + esc(r.file_url) + '" target="_blank" class="btn btn-sm btn-outline-primary">Lihat Bukti</a></td>';
                } else {
                    html += '<td class="text-muted">-</td>';
                }

                html += '<td>' + new Date(r.created_at).toLocaleDateString('id-ID') + '</td>';

                html += '<td class="text-nowrap">';
                if (!isAdmin) {
                    html += '<button class="btn btn-sm btn-warning btn-edit me-1" data-id="' + r.id + '">Edit</button>';
                }
                html += '<button class="btn btn-sm btn-danger btn-hapus" data-id="' + r.id + '">Hapus</button>';
                html += '</td>';

                html += '</tr>';
            });

            $('#tbodyLaporan').html(html);
        }

        // ---------- buka form tambah ----------
        $('#btnTambah').on('click', function () {
            bersihkanError();
            $('#formLaporan')[0].reset();
            $('#laporan_id').val('');
            $('#judulModal').text('Kirim Laporan');
            $('#infoFileLama').addClass('d-none');
            modalLaporan.show();
        });

        // ---------- buka form edit ----------
        $('#tbodyLaporan').on('click', '.btn-edit', function () {
            const id = $(this).data('id');
            const r = dataLaporan.find(function (x) { return x.id === id; });

            bersihkanError();
            $('#formLaporan')[0].reset();
            $('#laporan_id').val(r.id);
            $('#sensor_id').val(r.sensor_id);
            $('#deskripsi_laporan').val(r.deskripsi_laporan);
            $('#judulModal').text('Ubah Laporan');

            if (r.nama_file) {
                $('#infoFileLama').text('File saat ini: ' + r.nama_file + ' (kosongkan jika tidak ingin mengganti)')
                    .removeClass('d-none');
            } else {
                $('#infoFileLama').addClass('d-none');
            }

            modalLaporan.show();
        });

        // ---------- CREATE & UPDATE ----------
        $('#formLaporan').on('submit', function (e) {
            e.preventDefault();
            bersihkanError();

            const id = $('#laporan_id').val();
            const formData = new FormData(this);
            let url = urlBase;

            if (id) {
                url = urlBase + '/' + id;
                formData.append('_method', 'PUT'); // supaya file tetap terbaca di PHP
            }

            $.ajax({
                url: url,
                type: 'POST',
                data: formData,
                processData: false,
                contentType: false,
                dataType: 'json',
                beforeSend: function () {
                    tampilLoading();
                    $('#btnSimpan').prop('disabled', true);
                },
                success: function (res) {
                    modalLaporan.hide();
                    tampilPesan(res.message, 'success');
                    loadData();
                },
                error: function (xhr) {
                    if (xhr.status === 422) {
                        const errors = xhr.responseJSON.errors;
                        $.each(errors, function (field, pesan) {
                            $('[name="' + field + '"]').addClass('is-invalid');
                            $('.invalid-feedback[data-field="' + field + '"]').text(pesan[0]);
                        });
                    } else {
                        const pesan = xhr.responseJSON && xhr.responseJSON.message
                            ? xhr.responseJSON.message : 'Terjadi kesalahan pada server.';
                        modalLaporan.hide();
                        tampilPesan(pesan, 'danger');
                    }
                },
                complete: function () {
                    sembunyiLoading();
                    $('#btnSimpan').prop('disabled', false);
                }
            });
        });

        // ---------- DELETE ----------
        $('#tbodyLaporan').on('click', '.btn-hapus', function () {
            idHapus = $(this).data('id');
            modalHapus.show();
        });

        $('#btnKonfirmasiHapus').on('click', function () {
            $.ajax({
                url: urlBase + '/' + idHapus,
                type: 'DELETE',
                dataType: 'json',
                beforeSend: tampilLoading,
                success: function (res) {
                    modalHapus.hide();
                    tampilPesan(res.message, 'success');
                    loadData();
                },
                error: function (xhr) {
                    modalHapus.hide();
                    const pesan = xhr.responseJSON && xhr.responseJSON.message
                        ? xhr.responseJSON.message : 'Gagal menghapus laporan.';
                    tampilPesan(pesan, 'danger');
                },
                complete: sembunyiLoading
            });
        });

        loadData();
    });
</script>
@endpush