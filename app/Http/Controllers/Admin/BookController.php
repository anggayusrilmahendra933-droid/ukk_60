<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('category')->get();
        return view('admin.buku.index', compact('books'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.buku.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'isbn' => 'nullable|string|max:255|unique:books',
            'published_year' => 'nullable|integer|min:1000|max:' . (date('Y') + 1),
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        Book::create($request->all());

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil ditambahkan');
    }

    public function show(Book $buku)
    {
        return view('admin.buku.show', compact('buku'));
    }

    public function edit(Book $buku)
    {
        $categories = Category::all();
        return view('admin.buku.edit', compact('buku', 'categories'));
    }

    public function update(Request $request, Book $buku)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'isbn' => 'nullable|string|max:255|unique:books,isbn,' . $buku->id,
            'published_year' => 'nullable|integer|min:1000|max:' . (date('Y') + 1),
            'stock' => 'required|integer|min:0',
            'description' => 'nullable|string',
        ]);

        $buku->update($request->all());

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil diperbarui');
    }

    public function destroy(Book $buku)
    {
        $buku->delete();

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil dihapus');
    }
}
