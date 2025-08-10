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
        //
        
        $books = Book::all();
        return view('buku' , compact('books'));
        
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $data = $request->validate([
            'nama' => 'required' , 'max:30', 'min:5',
            'penulis' => 'required', 'max:30', 'min:5',
            'penerbit' => 'required', 'max:30', 'min:5',
        ]);

        Book::create($data);
        return redirect()->route('index')->with('success', 'book created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        //
        $book = Book::find($id);
        return view('edit', compact('book'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        //
        $data = $request->validate([
            'nama' => 'required', 'max:30', 'min:5',
            'penulis' => 'required', 'max:30', 'min:5',
            'penerbit' => 'required', 'max:30', 'min:5',
        ]);
        Book::findOrFail($id)->update($data);
        return redirect()->route('index')->with('success', 'book updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        //
        $books = Book::findOrFail($id);
        $books->delete();
        return redirect()->route('index')->with('success', 'book successfully deleted');
    }
}
