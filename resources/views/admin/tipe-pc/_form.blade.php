<div class="form-group">
    <label for="nama_tipe_pc">Nama Tipe PC</label>
    <input type="text" id="nama_tipe_pc" name="nama_tipe_pc"
        value="{{ old('nama_tipe_pc', $tipePc->nama_tipe_pc) }}" placeholder="Contoh: Reguler, VIP, Gaming Pro"
        class="form-control @error('nama_tipe_pc') is-invalid @enderror">
    @error('nama_tipe_pc')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
