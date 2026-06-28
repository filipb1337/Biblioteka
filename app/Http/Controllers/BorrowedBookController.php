<?php

namespace App\Http\Controllers;

#use Illuminate\Http\Request;
use App\Models\Book;

class BorrowedBookController extends Controller
{
    public function index(){
        $books = auth()->user()->borrowedBooks()->orderBy('title')->get();
        return view('borrowed.index',compact('books'));
    }
    public function store(Book $book){
        auth()->user()->borrowedBooks()->syncWithoutDetaching([$book->id,]);
        return back()->with('success','Książka została wypożyczona');
    }
    public function destroy(Book $book){
        auth()->user()->borrowedBooks()->detach($book->id);
        return back()->with('success','Książka została zwrócona');
    }
}
