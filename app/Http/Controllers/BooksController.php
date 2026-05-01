<?php

namespace App\Http\Controllers;

use App\Models\Books;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class BooksController extends Controller implements HasMiddleware
{
    /**
     * Daftarkan middleware untuk proteksi route berdasarkan permission.
     */
    public static function middleware(): array
    {
        return [
            // Gunakan alias 'permission' yang sudah didaftarkan di bootstrap/app.php
            new Middleware('permission:create books', only: ['create', 'store']),
            new Middleware('permission:edit books', only: ['edit', 'update']),
            new Middleware('permission:delete books', only: ['destroy']),
        ];
    }

    public function index()
    {
        $books = Books::latest()->paginate(10); 
        return view('books.index', compact('books'));
    }

    public function create()
    {
        return view('books.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul'   => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'harga'   => 'required|numeric|min:0',
            'stock'   => 'required|numeric|min:0',
            'tambah_stock' => 'required|numeric|min:1'
        ]);

        $book->incerement('stock', $validated['tambah_stock']);
        Books::create($validated);

        return redirect()->route('books.index')->with('success', 'stok buku berhasil ditambahkan!');
    }

    public function edit(Books $book)
    {
        return view('books.edit', compact('book'));
    }

    public function update(Request $request, Books $book)
    {
        // PENYESUAIAN: Menggunakan 'admin' (huruf kecil) sesuai database Anda
        if ($request->user()->hasRole('admin')) {
            // Admin bisa edit semua field
            $validated = $request->validate([
                'judul'   => 'required|string|max:255',
                'penulis' => 'required|string|max:255',
                'harga'   => 'required|numeric|min:0',
                'stock'   => 'required|numeric|min:0',
            ]);
        } else {
            // Non-admin (staff) hanya diizinkan update stok
            $validated = $request->validate([
                'stock'   => 'required|numeric|min:0',
            ]);
        }

        $book->update($validated);

        return redirect()->route('books.index')->with('success', 'Buku berhasil diperbarui!');
    }

    public function destroy(Books $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Buku berhasil dihapus!');
    }
}