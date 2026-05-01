<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Books;
use Illuminate\Http\Request;

class SalesController extends Controller
{
    public function index()
    {
        $sales = Sale::with('book')->latest()->paginate(10);
        return view('sales.index', compact('sales'));
    }

    public function create()
    {
        $books = Books::where('stock', '>', 0)->get();
        return view('sales.create', compact('books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_id' => 'required|exists:books,id',
            'jumlah' => 'required|numeric|min:1',
        ]);

        $book = Books::findOrFail($request->book_id);

        if ($book->stock < $request->jumlah) {
            return back()->withErrors(['jumlah' => 'Stok tidak mencukupi!']);
        }

        $total_harga = $book->harga * $request->jumlah;

        Sale::create([
            'book_id' => $request->book_id,
            'jumlah' => $request->jumlah,
            'total_harga' => $total_harga,
        ]);

        $book->decrement('stock', $request->jumlah);

        return redirect()->route('sales.index')->with('success', 'Penjualan berhasil dicatat!');
    }
}