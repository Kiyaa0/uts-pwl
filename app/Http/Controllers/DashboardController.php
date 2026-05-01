<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Books; // Pastikan pakai S sesuai file di app/Models
use App\Models\Sale; // Pastikan pakai S sesuai file di app/Models

class DashboardController extends Controller
{
    public function index()
    {
        // Pastikan nama class sama dengan yang di-import di atas (Books & Sales)
        $totalStok = Books::sum('stock') ?? 0;
        $totalTerjual = Sale::sum('jumlah') ?? 0;
        $totalPendapatan = Sale::sum('total_harga') ?? 0;

        return view('dashboard', compact('totalStok', 'totalTerjual', 'totalPendapatan'));
    }
}