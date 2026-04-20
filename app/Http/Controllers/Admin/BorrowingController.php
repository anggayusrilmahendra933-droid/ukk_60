<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Borrowing;
use App\Models\Book;
use App\Models\User;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['user', 'book'])->get();
        return view('admin.peminjaman.index', compact('borrowings'));
    }

    public function create()
    {
        $books = Book::where('stock', '>', 0)->get();
        $users = User::where('role', 'user')->get();
        return view('admin.peminjaman.create', compact('books', 'users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'borrowed_at' => 'required|date',
            'due_at' => 'required|date|after:borrowed_at',
        ]);

        $book = Book::find($request->book_id);
        if ($book->stock <= 0) {
            return back()->withErrors(['book_id' => 'Buku tidak tersedia']);
        }

        Borrowing::create([
            'user_id' => $request->user_id,
            'book_id' => $request->book_id,
            'borrowed_at' => $request->borrowed_at,
            'due_at' => $request->due_at,
            'status' => 'borrowed',
        ]);

        $book->decrement('stock');

        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman berhasil ditambahkan');
    }

    public function show(Borrowing $peminjaman)
    {
        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    public function edit(Borrowing $peminjaman)
    {
        $books = Book::all();
        $users = User::where('role', 'user')->get();
        return view('admin.peminjaman.edit', compact('peminjaman', 'books', 'users'));
    }

    public function update(Request $request, Borrowing $peminjaman)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'book_id' => 'required|exists:books,id',
            'borrowed_at' => 'required|date',
            'due_at' => 'required|date|after:borrowed_at',
            'returned_at' => 'nullable|date|after_or_equal:borrowed_at',
            'status' => 'required|in:borrowed,returned',
        ]);

        $oldBook = $peminjaman->book;
        $newBook = Book::find($request->book_id);

        if ($peminjaman->book_id != $request->book_id) {
            if ($newBook->stock <= 0 && $peminjaman->status == 'borrowed') {
                return back()->withErrors(['book_id' => 'Buku tidak tersedia']);
            }
            $oldBook->increment('stock');
            $newBook->decrement('stock');
        }

        if ($request->status == 'returned' && !$request->returned_at) {
            $request->merge(['returned_at' => now()]);
            $newBook->increment('stock');
        } elseif ($request->status == 'borrowed' && $peminjaman->status == 'returned') {
            $newBook->decrement('stock');
        }

        $peminjaman->update($request->all());

        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman berhasil diperbarui');
    }

    public function destroy(Borrowing $peminjaman)
    {
        if ($peminjaman->status == 'borrowed') {
            $peminjaman->book->increment('stock');
        }

        $peminjaman->delete();

        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman berhasil dihapus');
    }

    public function approve(Borrowing $borrowing)
    {
        if ($borrowing->status != 'pending') {
            return back()->withErrors(['status' => 'Peminjaman sudah diproses']);
        }

        $borrowing->update(['status' => 'borrowed']);
        $borrowing->book->decrement('stock');

        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman disetujui');
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status != 'borrowed') {
            return back()->withErrors(['status' => 'Buku sudah dikembalikan']);
        }

        $borrowing->update([
            'status' => 'returned',
            'returned_at' => now(),
        ]);
        $borrowing->book->increment('stock');

        return redirect()->route('admin.peminjaman.index')->with('success', 'Buku dikembalikan');
    }

    public function reject(Borrowing $borrowing)
    {
        if ($borrowing->status != 'pending') {
            return back()->withErrors(['status' => 'Peminjaman sudah diproses']);
        }

        $borrowing->update(['status' => 'rejected']);

        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman ditolak');
    }

    public function laporan()
    {
        $borrowings = Borrowing::with(['user', 'book'])->get();
        return view('admin.laporan.index', compact('borrowings'));
    }
}
