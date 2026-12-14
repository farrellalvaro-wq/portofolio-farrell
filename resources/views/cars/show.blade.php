@extends('layouts.main')

@section('title', $car->name)

@section('content')
    <h1>{{ $car->name }}</h1>
    <p>{{ $car->description }}</p>
    <p><strong>Harga:</strong> Rp {{ number_format($car->price, 0, ',', '.') }}</p>
    <p><strong>Stok:</strong> {{ $car->stock }} unit</p>
    <a href="{{ route('cars.index') }}">&larr; Kembali ke Daftar Mobil</a>
@endsection
