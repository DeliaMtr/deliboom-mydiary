<div class="row g-3 mb-4">
    <div class="col-md-6">
        <label for="judul" class="form-label">Judul</label>
        <input type="text" id="judul" name="judul"
               value="{{ old('judul', $diary->judul) }}"
               class="form-control @error('judul') is-invalid @enderror">
        @error('judul')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
 
    <div class="col-md-6">
        <label for="kategori_id" class="form-label">Kategori Perjalanan</label>
        <select id="kategori_id" name="kategori_id"
                class="form-select @error('kategori_id') is-invalid @enderror">
            <option value="">-- Pilih kategori --</option>
            @foreach ($kategori as $item)
                <option value="{{ $item->id }}"
                    @selected(old('kategori_id', $diary->kategori_id) == $item->id)>
                    {{ $item->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
 
   
<div class="col-md-6">
    <label for="tanggal" class="form-label">Tanggal Perjalanan</label>
    <input type="date" id="tanggal" name="tanggal"
           value="{{ old('tanggal', $diary->tanggal) }}"
           class="form-control @error('tanggal') is-invalid @enderror">
    @error('tanggal')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="col-md-6">
    <label for="foto" class="form-label">Foto Perjalanan</label>
    <input type="file" id="foto" name="foto"
       class="form-control @error('foto') is-invalid @enderror"
       accept="image/*">

    @error('foto')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
    
</div>

<div class="col-md-6">
    <label for="deskripsi" class="form-label">Cerita Perjalanan</label>
    <textarea id="deskripsi" name="deskripsi"
              class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $diary->deskripsi) }}</textarea>
    @error('deskripsi')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

</div>