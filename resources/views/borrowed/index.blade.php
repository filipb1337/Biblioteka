@extends('layouts.app')

@section('content')
<div class="container">
    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Moje książki</h1>

        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">
            Wróć do biblioteki
        </a>
    </div>

    @if ($books->isEmpty())
    <div class="empty-state">
        <h3>Brak wypożyczonych książek</h3>
        <p class="text-muted mb-4">
            Nie masz jeszcze żadnych książek na swojej liście.
        </p>

        <a href="{{ route('books.index') }}" class="btn btn-primary">
            Przejdź do biblioteki
        </a>
    </div>
    @else
        <div class="list-group">
            @foreach ($books as $book)
                <div class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                        <h5 class="mb-1">{{ $book->title }}</h5>

                        <small class="text-muted">
                            {{ $book->author }}

                            @if ($book->published_year)
                                — {{ $book->published_year }}
                            @endif
                        </small>
                    </div>

                    <form action="{{ route('borrowed.destroy', $book) }}" method="POST" data-confirm-return>
                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-sm">
                            Zwróć
                        </button>
                    </form>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection