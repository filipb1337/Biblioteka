@extends('layouts.app')

@section('content')
<div class="container">
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

<div class="library-header p-4 p-md-5 mb-4 rounded-4">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
        <div>
            <h1 class="mb-2">Biblioteka online</h1>
            <p class="mb-0">
                Przeglądaj książki, wypożyczaj je i zarządzaj swoją listą.
            </p>
        </div>

        @auth
            <a href="{{ route('borrowed.index') }}" class="btn btn-light">
                Moje książki
            </a>
        @endauth
    </div>
</div>

<div class="mb-4 search-box">
    <input
        type="text"
        id="bookSearch"
        class="form-control form-control-lg"
        placeholder="Szukaj po tytule lub autorze..."
    >
</div>

    <div class="row">
        @foreach ($books as $book)
            <div class="col-md-4 mb-4">
                <div class="card h-100"
                data-book-card
                data-title="{{strtolower($book->title)}}"
                data-author="{{strtolower($book->author)}}">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $book->title }}</h5>

                        <p class="card-text mb-1">
                            <strong>Autor:</strong> {{ $book->author }}
                        </p>

                        @if ($book->published_year)
                            <p class="card-text text-muted">
                                Rok wydania: {{ $book->published_year }}
                            </p>
                        @endif

                        <p class="card-text">
                            {{ $book->description }}
                        </p>

                        <div class="mt-auto">
                            @auth
                                @if (in_array($book->id, $borrowedIds))
                                    <button class="btn btn-secondary w-100" disabled>
                                        Już wypożyczona
                                    </button>
                                @else
                                    <form action="{{ route('borrowed.store', $book) }}" method="POST">
                                        @csrf

                                        <button type="submit" class="btn btn-primary w-100">
                                            Wypożycz
                                        </button>
                                    </form>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">
                                    Zaloguj się, aby wypożyczyć
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-4">
        {{ $books->links() }}
    </div>
</div>
@endsection