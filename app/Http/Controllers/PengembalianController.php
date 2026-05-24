<?php

namespace App\Http\Controllers;


use App\Models\Pengembalian;
use App\Models\Barang;
use Illuminate\Http\Request;

class PengembalianController extends Controller
{
    // Menampilkan halaman pengembalian
    public function index()
    {
        $pengembalian = Pengembalian::all();
        $barang = Barang::all();

        return view('pengembalian.index', compact('pengembalian', 'barang'));
    }

    // Form tambah data
    public function create()
    {
        $barang = Barang::all();

        return view('pengembalian.create', compact('barang'));
    }

    // Simpan data pengembalian
    public function store(Request $request)
    {
        $request->validate([
            'id_barang'            => 'required',
            'jumlah'               => 'required|numeric|min:1',
            'tanggal_kembali'      => 'required',
            'kondisi'              => 'required',
        ]);

        Pengembalian::create($request->all());

        $barang = Barang::findOrFail($request->id_barang);
        $barang->stok += $request->jumlah;
        $barang->save();

        return redirect()->route('pengembalian.index')
            ->with('success', 'Pengembalian berhasil ditambahkan');
    }

    // Hapus data
    public function destroy($id)
    {
        $data = Pengembalian::findOrFail($id);

        $barang = Barang::findOrFail($data->id_barang);
        $barang->stok -= $data->jumlah;
        $barang->save();

        $data->delete();

        return redirect()->route('pengembalian.index')
            ->with('success', 'Data berhasil dihapus');
    }
}