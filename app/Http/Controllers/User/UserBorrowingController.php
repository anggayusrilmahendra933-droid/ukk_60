<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Book;
use Illuminate\Http\Request;

class UserBorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::where('user_id', auth()->id())->with('book')->get();
        return view('user.peminjaman.index', compact('borrowings'));
    }

    public function show(Borrowing $peminjaman)
    {
        if ($peminjaman->user_id != auth()->id()) {
            abort(403);
        }
        return view('user.peminjaman.show', compact('peminjaman'));
    }

    public function store(Request $request, Book $book)
    {
        $request->validate([
            'due_at' => 'required|date|after:today',
        ]);

        if ($book->stock <= 0) {
            return back()->withErrors(['book' => 'Buku tidak tersedia']);
        }

        Borrowing::create([
            'user_id' => auth()->id(),
            'book_id' => $book->id,
            'borrowed_at' => now(),
            'due_at' => $request->due_at,
            'status' => 'pending',
        ]);

        return redirect()->route('user.peminjaman')->with('success', 'Permintaan peminjaman dikirim');
    }

    public function history()
    {
        $borrowings = Borrowing::where('user_id', auth()->id())->with('book')->orderBy('created_at', 'desc')->get();
        return view('user.riwayat.index', compact('borrowings'));
    }
}
