<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return Book::all();
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fields = $request->validate([
            "title" => "required|max:255",
            "author" => "required|max:255",
            "released_at" => "required"
        ]);

        $book = Book::create($fields);

        return $book;
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        return $book;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
         $fields = $request->validate([
            "title" => "required|max:255",
            "author" => "required|max:255",
            "released_at" => "required"
        ]);

        $book->update($fields);

        return $book;
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return ["message" => "The book was deleted!"];
    }
}
