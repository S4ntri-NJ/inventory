<?php

namespace App\Http\Controllers;

use App\Models\BarangKeluar;
use App\Models\Barang;
use Illuminate\Http\Request;

class BarangKeluarController extends Controller
{
    // Menampilkan halaman data barang keluar
    public function index()
    {
        $barangKeluar = BarangKeluar::all();
        $barang = Barang::all();

        return view('barang_keluar.index', compact('barangKeluar', 'barang'));
    }

    // Form tambah data
    public function create()
    {
        $barang = Barang::all();

        return view('barang_keluar.create', compact('barang'));
    }

    // Simpan data barang keluar
    public function store(Request $request)
    {
        $request->validate([
            'id_barang'       => 'required',
            'jumlah'          => 'required|numeric|min:1',
            'tanggal_keluar'  => 'required',
            'tujuan'          => 'required',
        ]);

        $barang = Barang::findOrFail($request->id_barang);

        if ($barang->stok < $request->jumlah) {
            return redirect()->back()->with('error', 'Stok tidak cukup');
        }

        BarangKeluar::create($request->all());

        $barang->stok -= $request->jumlah;
        $barang->save();

        return redirect()->route('barang_keluar.index')
            ->with('success', 'Barang keluar berhasil ditambahkan');
    }

    // Hapus data
    public function destroy($id)
    {
        $data = BarangKeluar::findOrFail($id);

        $barang = Barang::findOrFail($data->id_barang);
        $barang->stok += $data->jumlah;
        $barang->save();

        $data->delete();

        return redirect()->route('barang_keluar.index')
            ->with('success', 'Data berhasil dihapus');
    }
}
