@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h3 class="fw-bold mb-1">Riwayat Barang Keluar</h3>
                <p class="text-muted mb-0">
                    Daftar seluruh transaksi barang keluar
                </p>
            </div>

            <a href="{{ route('barang_keluar.create') }}" class="btn btn-danger">
                + Tambah Barang Keluar
            </a>

        </div>

        <!-- Alert -->
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <!-- Card -->
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-dark text-white">
                <h5 class="mb-0">Data Barang Keluar</h5>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-striped align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Barang</th>
                                <th width="15%">Jumlah</th>
                                <th width="20%">Tujuan</th>
                                <th width="20%">Tanggal Keluar</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($barangKeluar as $item)
                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $item->barang->nama_barang }}
                                    </td>

                                    <td>
                                        <span class="badge bg-danger">
                                            {{ $item->jumlah }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $item->tujuan }}
                                    </td>

                                    <td>
                                        {{ $item->tanggal_keluar }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="4" class="text-center text-muted py-4">
                                        Belum ada data barang keluar
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>
@endsection
