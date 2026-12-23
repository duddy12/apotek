<div class="mb-4">
    <label for="kode_obat" class="block font-medium">Kode Obat</label>
    <input type="text" id="kode_obat" name="kode_obat"
           value="{{ old('kode_obat', $obat->kode_obat ?? '') }}"
           required class="mt-1 w-full rounded-lg border-gray-300">
    @error('kode_obat')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="nama_obat" class="block font-medium">Nama Obat</label>
    <input type="text" id="nama_obat" name="nama_obat"
           value="{{ old('nama_obat', $obat->nama_obat ?? '') }}"
           required class="mt-1 w-full rounded-lg border-gray-300">
    @error('nama_obat')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="kategori_id" class="block font-medium">Kategori Obat</label>
    <select id="kategori_id" name="kategori_id" required
            class="mt-1 w-full rounded-lg border-gray-300">
        <option value="">Pilih kategori</option>
        @foreach ($kategori as $item)
            <option value="{{ $item->id }}"
                @selected(old('kategori_id', $obat->kategori_id ?? '') == $item->id)>
                {{ $item->nama_kategori }}
            </option>
        @endforeach
    </select>
    @error('kategori_id')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="satuan_id" class="block font-medium">Satuan Obat</label>
    <select id="satuan_id" name="satuan_id" required
            class="mt-1 w-full rounded-lg border-gray-300">
        <option value="">Pilih satuan</option>
        @foreach ($satuan as $item)
            <option value="{{ $item->id }}"
                @selected(old('satuan_id', $obat->satuan_id ?? '') == $item->id)>
                {{ $item->nama_satuan }}
            </option>
        @endforeach
    </select>
    @error('satuan_id')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="harga_jual" class="block font-medium">Harga Jual (Rp)</label>
    <input type="number" id="harga_jual" name="harga_jual"
           value="{{ old('harga_jual', $obat->harga_jual ?? '') }}"
           min="0" step="0.01" required
           class="mt-1 w-full rounded-lg border-gray-300">
    @error('harga_jual')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <label for="deskripsi" class="block font-medium">Deskripsi</label>
    <textarea id="deskripsi" name="deskripsi" rows="3"
              class="mt-1 w-full rounded-lg border-gray-300">{{ old('deskripsi', $obat->deskripsi ?? '') }}</textarea>
    @error('deskripsi')
        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
    @enderror
</div>

<div class="mb-4">
    <input type="hidden" name="resep_dokter" value="0">
    <label class="flex items-center gap-2">
        <input type="checkbox" name="resep_dokter" value="1"
               @checked(old('resep_dokter', $obat->resep_dokter ?? false))>
        Memerlukan resep dokter
    </label>
</div>

<div class="mb-4">
    <input type="hidden" name="is_active" value="0">
    <label class="flex items-center gap-2">
        <input type="checkbox" name="is_active" value="1"
               @checked(old('is_active', $obat->is_active ?? true))>
        Obat aktif
    </label>
</div>