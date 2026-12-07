@php
    $daftarJenis = ['Kelembapan Tanah', 'Suhu', 'pH', 'Curah Hujan'];
@endphp

<div class="mb-3">
    <label for="nama_sensor" class="form-label">Nama Sensor</label>
    <input type="text" name="nama_sensor" id="nama_sensor"
        class="form-control @error('nama_sensor') is-invalid @enderror"
        value="{{ old('nama_sensor', $sensor->nama_sensor ?? '') }}">
    @error('nama_sensor')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="jenis_sensor" class="form-label">Jenis Sensor</label>
    <select name="jenis_sensor" id="jenis_sensor"
        class="form-select @error('jenis_sensor') is-invalid @enderror">
        <option value="">-- Pilih jenis sensor --</option>
        @foreach ($daftarJenis as $jenis)
            <option value="{{ $jenis }}"
                {{ old('jenis_sensor', $sensor->jenis_sensor ?? '') === $jenis ? 'selected' : '' }}>
                {{ $jenis }}
            </option>
        @endforeach
    </select>
    @error('jenis_sensor')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="lokasi_lahan" class="form-label">Lokasi Lahan</label>
    <input type="text" name="lokasi_lahan" id="lokasi_lahan"
        class="form-control @error('lokasi_lahan') is-invalid @enderror"
        value="{{ old('lokasi_lahan', $sensor->lokasi_lahan ?? '') }}">
    @error('lokasi_lahan')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="ambang_batas" class="form-label">Ambang Batas</label>
    <input type="text" name="ambang_batas" id="ambang_batas"
        class="form-control @error('ambang_batas') is-invalid @enderror"
        value="{{ old('ambang_batas', $sensor->ambang_batas ?? '') }}">
    @error('ambang_batas')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea name="deskripsi" id="deskripsi" rows="3"
        class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $sensor->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>