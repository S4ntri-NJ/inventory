@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="mb-0">Tambah Barang Keluar</h3>
        
        <a href="{{ route('barang_keluar.index') }}" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('barang_keluar.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="id_barang" class="form-label">Nama Barang</label>
                    <select class="form-select" id="id_barang" name="id_barang" required>
                        <option value="" disabled selected>Pilih Barang</option>
                        @foreach($barang as $item)
                            <option value="{{ $item->id }}">{{ $item->nama_barang }} (Kode: {{ $item->kode_barang }}, Stok: {{ $item->stok }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="jumlah" class="form-label">Jumlah</label>
                    <input type="number" class="form-control" id="jumlah" name="jumlah" min="1" required placeholder="Masukkan jumlah barang">
                </div>

                <div class="mb-3">
                    <label for="tanggal_keluar" class="form-label">Tanggal Keluar</label>
                    <input type="date" class="form-control" id="tanggal_keluar" name="tanggal_keluar" required value="{{ date('Y-m-d') }}">
                </div>

                <div class="mb-3">
                    <label for="tujuan" class="form-label">Tujuan</label>
                    <input type="text" class="form-control" id="tujuan" name="tujuan" required placeholder="Contoh: Klien A, Proyek B, dll.">
                </div>

                <div class="text-end">
                    <button type="reset" class="btn btn-light me-2">Reset</button>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
@endsection
