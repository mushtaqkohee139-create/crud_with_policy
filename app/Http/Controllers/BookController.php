<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // add this

class BookController extends Controller
{
    use AuthorizesRequests; // <-- add this

    public function create(){
        return view('bookcreate');
    }

    public function store(Request $request){
        $request->validate([
            'title'=>'required',
            'price'=>'required|numeric',
            'description'=>'required',
        ]);

        Auth::user()->books()->create($request->all());

        return redirect()->route('dashboard')->with('success','Book added successfully!');
    }

    public function show(Book $book){
        $this->authorize('view', $book);
        return view('bookshow', compact('book'));
    }

    public function edit(Book $book){
        $this->authorize('update', $book);
        return view('bookedit', compact('book'));
    }

    public function update(Request $request, Book $book){
        $this->authorize('update', $book);

        $request->validate([
            'title'=>'required',
            'price'=>'required|numeric',
            'description'=>'required',
        ]);

        $book->update($request->all());

        return redirect()->route('dashboard')->with('success','Book updated successfully!');
    }

    public function destroy(Book $book){
        $this->authorize('delete', $book);
        $book->delete();
        return redirect()->route('dashboard')->with('success','Book deleted successfully!');
    }
}
