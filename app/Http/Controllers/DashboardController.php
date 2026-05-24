<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\BarangKeluar;
use App\Models\Pengembalian;

class DashboardController extends Controller
{
    public function index()
    {
        // Total master barang
        $totalBarang = Barang::count();

        // Total stok seluruh barang
        $totalStok = Barang::sum('stok');

        // Stok menipis
        $stokMenipis = Barang::where('stok', '<=', 10)->count();

        // Total transaksi barang keluar
        $totalBarangKeluar = BarangKeluar::count();

        // Total pengembalian
        $totalPengembalian = Pengembalian::count();

        return view('dashboard', compact(
            'totalBarang',
            'totalStok',
            'stokMenipis',
            'totalBarangKeluar',
            'totalPengembalian'
        ));
    }
}