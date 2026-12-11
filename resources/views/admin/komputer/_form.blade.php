<div class="form-group">
    <label for="tipe_pc_id">Tipe PC</label>
    <select id="tipe_pc_id" name="tipe_pc_id" class="form-control @error('tipe_pc_id') is-invalid @enderror">
        <option value="">-- Pilih Tipe PC --</option>
        @foreach ($tipePc as $item)
            <option value="{{ $item->id }}" @selected(old('tipe_pc_id', $komputer->tipe_pc_id) == $item->id)>
                {{ $item->nama_tipe_pc }}
            </option>
        @endforeach
    </select>
    @error('tipe_pc_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="nama_pc">Nama PC</label>
    <input type="text" id="nama_pc" name="nama_pc" value="{{ old('nama_pc', $komputer->nama_pc) }}"
        placeholder="Contoh: PC-16" class="form-control @error('nama_pc') is-invalid @enderror">
    @error('nama_pc')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="spesifikasi">Spesifikasi</label>
    <textarea id="spesifikasi" name="spesifikasi" rows="3"
        class="form-control @error('spesifikasi') is-invalid @enderror">{{ old('spesifikasi', $komputer->spesifikasi) }}</textarea>
    @error('spesifikasi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="harga_per_jam">Harga per Jam (Rp)</label>
    <input type="number" min="0" id="harga_per_jam" name="harga_per_jam"
        value="{{ old('harga_per_jam', $komputer->harga_per_jam ?? 5000) }}"
        class="form-control @error('harga_per_jam') is-invalid @enderror">
    @error('harga_per_jam')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="status">Status PC</label>
    <select id="status" name="status" class="form-control @error('status') is-invalid @enderror">
        @foreach (['tersedia' => 'Tersedia', 'dipakai' => 'Dipakai', 'rusak' => 'Rusak'] as $val => $label)
            <option value="{{ $val }}" @selected(old('status', $komputer->status) == $val)>
                {{ $label }}
            </option>
        @endforeach
    </select>
    @error('status')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="gambar">Foto Komputer</label>

    @if ($komputer->gambar)
        <div class="mb-2">
            <img src="{{ $komputer->gambar_url }}" alt="Foto {{ $komputer->nama_pc }}"
                class="img-thumbnail" style="max-height: 150px;">
            <small class="form-text text-muted">Foto saat ini. Pilih file baru hanya jika ingin menggantinya.</small>
        </div>
    @endif

    <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp"
        class="form-control-file @error('gambar') is-invalid @enderror">
    <small class="form-text text-muted">Format JPG, PNG, atau WEBP. Maksimal 5 MB.</small>
    @error('gambar')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
