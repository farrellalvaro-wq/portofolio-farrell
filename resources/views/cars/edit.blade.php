@extends('layouts.main')

@section('title', 'Edit Mobil')

@section('content')
    <h1>Edit Data Mobil</h1>

    <form action="{{ route('cars.update', $car) }}" method="POST" class="crud-form">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label>Nama Mobil</label>
            <input type="text" name="name" value="{{ old('name', $car->name) }}" required>
        </div>

        <div class="form-group">
            <label>Tipe / Kategori</label>
            <select name="category_id">
                <option value="">-- Pilih Tipe --</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ $car->category_id == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label>Harga (Rp)</label>
            <input type="number" name="price" value="{{ old('price', $car->price) }}" required>
        </div>

        <div class="form-group">
            <label>Stok Unit</label>
            <input type="number" name="stock" value="{{ old('stock', $car->stock) }}" required>
        </div>

        <div class="form-group">
            <label>Deskripsi</label>
            <textarea name="description" rows="4">{{ old('description', $car->description) }}</textarea>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-edit">Update Mobil</button>
            <a href="{{ route('cars.index') }}" class="btn btn-cancel">Batal</a>
        </div>
    </form>
@endsection
