@extends('layouts.app')

@section('title', 'Mekân Rehberi')

@section('content')
    <h1>Restoran ve Mekân Rehberi</h1>
    <p>Yakınındaki mekânları bul ve yorumları oku.</p>

    <form action="{{ route('restaurants.index') }}" method="GET">
        <label for="q">Mekân veya semt ara:</label>
        <input id="q" type="text" name="q" value="{{ $search }}">
        <button type="submit">Ara</button>
    </form>

    <h2>Mekanlar</h2>
    <p>Toplam {{ $restaurants->count() }} mekân bulundu.</p>

    @forelse ($restaurants as $restaurant)
        <div class="mekan">
            <div class="emoji">{{ $restaurant->emoji }}</div>
            <h3>{{ $restaurant->name }}</h3>
            <p>{{ $restaurant->category }}</p>
            <p>{{ $restaurant->district }}, {{ $restaurant->city }}</p>
            <p class="puan">Puan: {{ number_format($restaurant->average_rating, 1) }} / 5</p>
            <p>{{ $restaurant->reviews_count }} yorum</p>
            <a href="{{ route('restaurants.show', $restaurant) }}">Detay ve yorumlar</a>
        </div>
    @empty
        <p>Aradığın mekân bulunamadı.</p>
    @endforelse
@endsection
