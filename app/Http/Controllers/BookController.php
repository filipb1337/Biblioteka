<?php

namespace App\Http\Controllers;

use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::orderBy('title')->paginate(12);

        $borrowedIds = auth()->check()
            ? auth()->user()->borrowedBooks()->pluck('books.id')->toArray()
            : [];

        return view('books.index', compact('books', 'borrowedIds'));
    }
}