<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;

class UserBookController extends Controller
{
    public function index(Request $request)
    {
        $query = Book::with('category')->where('stock', '>', 0);

        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('author', 'like', '%' . $request->search . '%');
            });
        }

        $books = $query->paginate(12);
        return view('user.buku.index', compact('books'));
    }

    public function show(Book $buku)
    {
        return view('user.buku.show', compact('buku'));
    }
}
