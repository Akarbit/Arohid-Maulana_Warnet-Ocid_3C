<div class="form-group">
    <label for="nama">Nama</label>
    <input type="text" id="nama" name="nama" value="{{ old('nama', $pelanggan->nama) }}"
        class="form-control @error('nama') is-invalid @enderror">
    @error('nama')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="no_hp">Nomor HP</label>
    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $pelanggan->no_hp) }}"
        placeholder="Contoh: 081234567890" class="form-control @error('no_hp') is-invalid @enderror">
    @error('no_hp')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="alamat">Alamat</label>
    <textarea id="alamat" name="alamat" rows="3"
        class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $pelanggan->alamat) }}</textarea>
    @error('alamat')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
