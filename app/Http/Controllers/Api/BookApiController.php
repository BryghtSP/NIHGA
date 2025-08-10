<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class BookApiController extends Controller
{
    //
    public function index(){
        $books = Book::all();
        return response()->json([
            'msg' => true,
            'data' => $books
        ]);
    }
}
