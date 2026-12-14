@extends('layouts.main')

@section('title', 'Tambah Mobil Baru')

@section('content')
    <h1>Tambah Mobil Baru</h1>

    <form action="{{ route('cars.store') }}" method="POST" class="crud-form">
        @csrf
        <div class="form-group">
            <label>Nama Mobil</label>
            <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Daihatsu Xenia 2022">
        </div>

        <div class="form-group">
            <label>Tipe / Kategori</label>
            <select name="category_id">
                <option value="">-- Pilih Tipe --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="price" value="{{ old('price') }}" required placeholder="Contoh: 175000000">
        </div>

        <div class="form-group">
            <label>Stok Unit</label>
            <input type="number" name="stock" value="{{ old('stock', 1) }}" required>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="description" rows="4" placeholder="Kondisi mesin, pajak, kelengkapan surat...">{{ old('description') }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-add">Simpan Mobil</button>
            <a href="{{ route('cars.index') }}" class="btn btn-cancel">Batal</a>
        </div>
    </form>
@endsection
