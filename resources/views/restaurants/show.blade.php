@extends('layouts.app')

@section('title', $restaurant->name)

@section('content')
    <a href="{{ route('restaurants.index') }}">← Mekân listesine dön</a>

    <div class="mekan">
        <div class="emoji">{{ $restaurant->emoji }}</div>
        <h1>{{ $restaurant->name }}</h1>
        <p>{{ $restaurant->category }}</p>
        <p>{{ $restaurant->district }}, {{ $restaurant->city }}</p>
        <p>{{ $restaurant->description }}</p>
        <p class="puan">Ortalama puan: {{ number_format($restaurant->average_rating, 1) }} / 5</p>
    </div>

    @if (session('success'))
        <p class="basari">{{ session('success') }}</p>
    @endif

    <div class="kutu">
        <h2>Yorum ekle</h2>
        <form method="POST" action="{{ route('reviews.store', $restaurant) }}">
            @csrf

            <label for="author">Adın:</label>
            <input id="author" name="author" value="{{ old('author') }}" maxlength="60" required>
            @error('author')
                <p class="hata">{{ $message }}</p>
            @enderror

            <label for="rating">Puanın:</label>
            <select id="rating" name="rating" required>
                <option value="">Puan seç</option>
                @for ($i = 5; $i >= 1; $i--)
                    <option value="{{ $i }}" @selected(old('rating') == $i)>{{ $i }}</option>
                @endfor
            </select>
            @error('rating')
                <p class="hata">{{ $message }}</p>
            @enderror

            <label for="comment">Yorumun:</label>
            <textarea id="comment" name="comment" required>{{ old('comment') }}</textarea>
            @error('comment')
                <p class="hata">{{ $message }}</p>
            @enderror

            <button type="submit">Yorumu kaydet</button>
        </form>
    </div>

    <h2>Yorumlar</h2>
    @forelse ($restaurant->reviews as $review)
        <div class="kutu">
            <b>{{ $review->author }}</b>
            <p class="puan">Puan: {{ $review->rating }} / 5</p>
            <p>{{ $review->comment }}</p>
        </div>
    @empty
        <p>Henüz yorum yok.</p>
    @endforelse
@endsection
