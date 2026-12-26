@extends('layouts.app')

@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <!-- Header -->
    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Edit Peralatan</h1>
            <p class="text-sm text-gray-500 mt-1">Perbarui informasi dan spesifikasi peralatan fotografi.</p>
        </div>
        <a href="{{ route('admin.items.index') }}" class="text-xs font-semibold text-gray-600 hover:text-slate-900 flex items-center bg-gray-50 hover:bg-gray-100 px-3 py-2 rounded-xl transition">
            &larr; Kembali
        </a>
    </div>

    @if($errors->any())
        <div class="bg-rose-50 border border-rose-200 text-rose-700 p-4 rounded-2xl text-sm">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
        <form action="{{ route('admin.items.update', $item->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Nama & Brand -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Nama Barang</label>
                    <input type="text" name="name" value="{{ old('name', $item->name) }}" required class="w-full mt-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Brand / Merek</label>
                    <input type="text" name="brand" value="{{ old('brand', $item->brand) }}" required class="w-full mt-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
                </div>
            </div>

            <!-- Model & Kategori -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Model</label>
                    <input type="text" name="model" value="{{ old('model', $item->model) }}" required class="w-full mt-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Kategori</label>
                    <select name="category_id" required class="w-full mt-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
                        <option value="">Pilih Kategori</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" {{ old('category_id', $item->category_id) == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Sub Kategori</label>
                    <select name="sub_category_id" required class="w-full mt-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
                        <option value="">Pilih Sub Kategori</option>
                        @foreach($categories as $category)
                            @foreach($category->subCategories as $sub)
                                <option value="{{ $sub->id }}" {{ old('sub_category_id', $item->sub_category_id) == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                            @endforeach
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Kode Aset & Serial Number -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Kode Aset</label>
                    <input type="text" name="asset_code" value="{{ old('asset_code', $item->asset_code) }}" required class="w-full mt-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Nomor Seri (Serial Number)</label>
                    <input type="text" name="serial_number" value="{{ old('serial_number', $item->serial_number) }}" required class="w-full mt-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
                </div>
            </div>

            <!-- Kondisi, Status, Nilai Barang, Value Tier -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Kondisi</label>
                    <select name="condition" required class="w-full mt-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
                        <option value="baik" {{ old('condition', $item->condition) === 'baik' ? 'selected' : '' }}>Baik</option>
                        <option value="perlu_perawatan" {{ old('condition', $item->condition) === 'perlu_perawatan' ? 'selected' : '' }}>Perlu Perawatan</option>
                        <option value="rusak" {{ old('condition', $item->condition) === 'rusak' ? 'selected' : '' }}>Rusak</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Status</label>
                    <select name="status" required class="w-full mt-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
                        <option value="tersedia" {{ old('status', $item->status) === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="dipinjam" {{ old('status', $item->status) === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                        <option value="maintenance" {{ old('status', $item->status) === 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                        <option value="rusak" {{ old('status', $item->status) === 'rusak' ? 'selected' : '' }}>Rusak</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Nilai Barang (Rp)</label>
                    <input type="number" name="item_value" value="{{ old('item_value', $item->item_value) }}" required class="w-full mt-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Golongan (Tier)</label>
                    <select name="value_tier" required class="w-full mt-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
                        <option value="tinggi" {{ old('value_tier', $item->value_tier) === 'tinggi' ? 'selected' : '' }}>Tinggi</option>
                        <option value="menengah" {{ old('value_tier', $item->value_tier) === 'menengah' ? 'selected' : '' }}>Menengah</option>
                        <option value="rendah" {{ old('value_tier', $item->value_tier) === 'rendah' ? 'selected' : '' }}>Rendah</option>
                    </select>
                </div>
            </div>

            <!-- Tarif Denda Harian -->
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Tarif Denda Harian (Rp)</label>
                <input type="number" name="daily_fine_rate" value="{{ old('daily_fine_rate', $item->daily_fine_rate) }}" required class="w-full mt-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">
            </div>

            <!-- Foto Barang -->
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Foto Barang (Opsional)</label>
                @if($item->photo)
                    <div class="my-2">
                        <img src="{{ asset('storage/' . $item->photo) }}" class="w-20 h-20 object-cover rounded-xl border border-gray-200 shadow-sm">
                    </div>
                @endif
                <input type="file" name="photo" class="w-full mt-1 bg-gray-50 border border-gray-200 rounded-xl px-3 py-2 text-sm">
            </div>

            <!-- Spesifikasi -->
            <div>
                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Spesifikasi & Keterangan</label>
                <textarea name="specification" rows="3" class="w-full mt-1 bg-gray-50 border border-gray-200 rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-amber-500 focus:outline-none">{{ old('specification', $item->specification) }}</textarea>
            </div>

            <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold py-3 rounded-xl text-sm transition shadow-lg shadow-amber-500/20">Perbarui Data Barang</button>
        </form>
    </div>
</div>
@endsection