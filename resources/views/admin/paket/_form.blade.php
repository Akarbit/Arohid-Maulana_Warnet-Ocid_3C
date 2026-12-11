<div class="form-group">
    <label for="tipe_pc_id">Tipe PC</label>
    <select id="tipe_pc_id" name="tipe_pc_id" class="form-control @error('tipe_pc_id') is-invalid @enderror">
        <option value="">-- Pilih Tipe PC --</option>
        @foreach ($tipePc as $item)
            <option value="{{ $item->id }}" @selected(old('tipe_pc_id', $paket->tipe_pc_id) == $item->id)>
                {{ $item->nama_tipe_pc }}
            </option>
        @endforeach
    </select>
    @error('tipe_pc_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-group">
    <label for="nama_paket">Nama Paket</label>
    <input type="text" id="nama_paket" name="nama_paket" value="{{ old('nama_paket', $paket->nama_paket) }}"
        placeholder="Contoh: Reguler 3 Jam" class="form-control @error('nama_paket') is-invalid @enderror">
    @error('nama_paket')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="form-row">
    <div class="form-group col-md-4">
        <label for="durasi_jam">Durasi (jam)</label>
        <input type="number" min="1" max="24" id="durasi_jam" name="durasi_jam"
            value="{{ old('durasi_jam', $paket->durasi_jam ?? 1) }}"
            class="form-control @error('durasi_jam') is-invalid @enderror">
        @error('durasi_jam')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group col-md-4">
        <label for="harga">Harga (Rp)</label>
        <input type="number" min="0" id="harga" name="harga" value="{{ old('harga', $paket->harga ?? 5000) }}"
            class="form-control @error('harga') is-invalid @enderror">
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="form-group col-md-4">
        <label for="stok">Stok</label>
        <input type="number" min="0" id="stok" name="stok" value="{{ old('stok', $paket->stok ?? 10) }}"
            class="form-control @error('stok') is-invalid @enderror">
        @error('stok')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="form-group">
    <label for="gambar">Gambar Paket</label>

    @if ($paket->gambar)
        <div class="mb-2">
            <img src="{{ $paket->gambar_url }}" alt="Gambar {{ $paket->nama_paket }}" class="img-thumbnail"
                style="max-height: 150px;">
            <small class="form-text text-muted">Gambar saat ini. Pilih file baru hanya jika ingin menggantinya.</small>
        </div>
    @endif

    <input type="file" id="gambar" name="gambar" accept=".jpg,.jpeg,.png,.webp"
        class="form-control-file @error('gambar') is-invalid @enderror">
    <small class="form-text text-muted">Format JPG, PNG, atau WEBP. Maksimal 5 MB.</small>
    @error('gambar')
        <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
</div>
