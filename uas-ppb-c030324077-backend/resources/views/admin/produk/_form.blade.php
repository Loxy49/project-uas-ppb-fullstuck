@if ($errors->any())
    <div class="rounded bg-red-100 border border-red-300 text-red-700 px-4 py-3 text-sm">
        <ul class="list-disc list-inside">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Kode Produk</label>
    <input type="text" name="kode_produk" value="{{ old('kode_produk', $produk->kode_produk ?? '') }}"
           placeholder="Contoh: DC 001" required
           class="w-full rounded border-gray-300 focus:border-slate-500 focus:ring-slate-500 px-3 py-2 border">
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Nama Produk</label>
    <input type="text" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk ?? '') }}" required
           class="w-full rounded border-gray-300 focus:border-slate-500 focus:ring-slate-500 px-3 py-2 border">
</div>

<div>
    <label class="block text-sm font-medium text-slate-700 mb-1">Deskripsi</label>
    <textarea name="deskripsi" rows="3"
              class="w-full rounded border-gray-300 focus:border-slate-500 focus:ring-slate-500 px-3 py-2 border">{{ old('deskripsi', $produk->deskripsi ?? '') }}</textarea>
</div>

<div class="grid grid-cols-2 gap-4">
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Harga (Rp)</label>
        <input type="number" step="0.01" min="0" name="harga" value="{{ old('harga', $produk->harga ?? '') }}" required
               class="w-full rounded border-gray-300 focus:border-slate-500 focus:ring-slate-500 px-3 py-2 border">
    </div>
    <div>
        <label class="block text-sm font-medium text-slate-700 mb-1">Stok</label>
        <input type="number" min="0" name="stok" value="{{ old('stok', $produk->stok ?? '') }}" required
               class="w-full rounded border-gray-300 focus:border-slate-500 focus:ring-slate-500 px-3 py-2 border">
    </div>
</div>
