<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BelajarController extends Controller
{
    //
    public function index(){
        $books = Book::all();
        return view('master', compact('books'));
    }
}
