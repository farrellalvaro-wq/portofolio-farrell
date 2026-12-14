@extends('layouts.main')

@section('title', 'Daftar Mobil Bekas')

@section('content')
    <div class="header-action">
        <h1>Daftar Mobil Bekas</h1>
        <a href="{{ route('cars.create') }}" class="btn btn-add">+ Tambah Mobil</a>
    </div>

    @if(session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form method="GET" action="{{ route('cars.index') }}" class="search-form">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari mobil...">
        <select name="category">
            <option value="">Semua Tipe</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        <button type="submit">Cari</button>
    </form>

    @if($cars->isEmpty())
        <p>Belum ada mobil tersedia.</p>
    @else
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Mobil</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cars as $index => $car)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td><a href="{{ route('cars.show', $car) }}">{{ $car->name }}</a></td>
                        <td>Rp {{ number_format($car->price, 0, ',', '.') }}</td>
                        <td>{{ $car->stock }}</td>
                        <td class="action-buttons">
                            <a href="{{ route('cars.edit', $car) }}" class="btn btn-edit">Edit</a>
                            <form action="{{ route('cars.destroy', $car) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus mobil ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-delete">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
