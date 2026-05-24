@extends('layouts.app')

@section('content')
    <div class="container-fluid">

        <!-- Header -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h3 class="fw-bold mb-1">Riwayat Pengembalian</h3>
                <p class="text-muted mb-0">
                    Daftar seluruh data pengembalian barang
                </p>
            </div>

            <a href="{{ route('pengembalian.create') }}" class="btn btn-warning text-dark fw-semibold">
                + Tambah Pengembalian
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

            <div class="card-header bg-warning">
                <h5 class="mb-0 text-dark fw-bold">
                    Data Pengembalian
                </h5>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-striped align-middle">

                        <thead class="table-dark">
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Barang</th>
                                <th width="15%">Jumlah</th>
                                <th width="20%">Pengembali</th>
                                <th width="15%">Kondisi</th>
                                <th width="20%">Tanggal Kembali</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($pengembalian as $item)
                                <tr>

                                    <td>{{ $loop->iteration }}</td>

                                    <td>
                                        {{ $item->barang->nama_barang }}
                                    </td>

                                    <td>
                                        <span class="badge bg-warning text-dark">
                                            {{ $item->jumlah }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $item->pengembali }}
                                    </td>

                                    <td>
                                        @if ($item->kondisi == 'Baik')
                                            <span class="badge bg-success">
                                                Baik
                                            </span>
                                        @elseif($item->kondisi == 'Rusak Ringan')
                                            <span class="badge bg-warning text-dark">
                                                Rusak Ringan
                                            </span>
                                        @elseif($item->kondisi == 'Rusak Berat')
                                            <span class="badge bg-danger">
                                                Rusak Berat
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                {{ $item->kondisi }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $item->tanggal_kembali }}
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">
                                        Belum ada data pengembalian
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
