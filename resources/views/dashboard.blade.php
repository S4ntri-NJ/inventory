@extends('layouts.app') {{-- Sesuaikan dengan nama file layout utama yang kamu buat di atas --}}

@section('content')
    <div class="container-fluid px-0 mt-4">

        <!-- Row 1: Ringkasan Kartu (Stats Cards) -->
        <div class="row g-3 mb-4">
            <!-- Barang Masuk (Hari Ini) -->
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm p-3 h-100">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted fw-normal mb-1">Barang Masuk</h6>
                            <h3 class="fw-bold">{{ $totalBarang }}</h3>
                        </div>
                        <div class="bg-success bg-opacity-10 text-success rounded p-3">
                            <i class="fas fa-arrow-down-long fa-2x"></i>
                        </div>
                    </div>
                    <div class="mt-3 small text-muted">
                        Logistik hari ini
                    </div>
                </div>
            </div>

            <!-- Barang Keluar (Hari Ini) -->
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm p-3 h-100">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted fw-normal mb-1">Barang Keluar</h6>
                            <h3 class="fw-bold">
                                {{ $totalBarangKeluar }}
                            </h3>
                        </div>
                        <div class="bg-warning bg-opacity-10 text-warning rounded p-3">
                            <i class="fas fa-arrow-up-long fa-2x"></i>
                        </div>
                    </div>
                    <div class="mt-3 small text-muted">
                        Telah dikirim ke kurir
                    </div>
                </div>
            </div>

            <!-- Barang Pengembalian / Retur (Hari Ini) -->
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm p-3 h-100">
                    <div class="d-flex align-items-center justify-content-between">
                        <div>
                            <h6 class="text-muted fw-normal mb-1">Pengembalian (Retur)</h6>
                            <h3 class="mb-0 fw-bold text-info">
                                {{ $totalPengembalian }}
                            </h3>
                        </div>
                        <div class="bg-info bg-opacity-10 text-info rounded p-3">
                            <i class="fas fa-rotate-left fa-2x"></i>
                        </div>
                    </div>
                    <div class="mt-3 small text-muted">
                        Perlu pengecekan kondisi
                    </div>
                </div>
            </div>
        </div>

        <!-- Row 2: Tabel Aktivitas & Kontrol Cepat -->
        <div class="row g-3">
            <!-- Tabel Aktivitas Terbaru -->
            <div class="col-12 col-lg-8">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5 class="mb-0 fw-bold">Aktivitas Gudang Terbaru</h5>
                        <a href="#" class="btn btn-sm btn-outline-primary border-0">Lihat Semua</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>ID Transaksi</th>
                                    <th>Nama Barang</th>
                                    <th>Tipe</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="fw-medium">#TRX-9081</td>
                                    <td>Karton Box Ukuran L</td>
                                    <td><span class="badge bg-success-subtle text-success p-2">Masuk</span></td>
                                    <td>500 pcs</td>
                                    <td class="text-muted small">Selesai</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">#TRX-9080</td>
                                    <td>Bubble Wrap 50m</td>
                                    <td><span class="badge bg-danger-subtle text-danger p-2">Keluar</span></td>
                                    <td>20 roll</td>
                                    <td class="text-muted small">Selesai</td>
                                </tr>
                                <tr>
                                    <td class="fw-medium">#TRX-9079</td>
                                    <td>Isolasi Lakban Cokelat</td>
                                    <td><span class="badge bg-success-subtle text-success p-2">Masuk</span></td>
                                    <td>100 pcs</td>
                                    <td class="text-muted small">Diproses</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Stok Paling Menipis -->
            <div class="col-12 col-lg-4">
                <div class="card border-0 shadow-sm p-4 h-100">
                    <h5 class="mb-4 fw-bold">Peringatan Stok</h5>
                    <div class="d-flex flex-column gap-3">

                        <!-- Item 1 -->
                        <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light">
                            <div>
                                <div class="fw-medium text-dark">Palet Kayu Standar</div>
                                <small class="text-muted">Rak A-12</small>
                            </div>
                            <span class="badge bg-danger rounded-pill">Sisa 2</span>
                        </div>

                        <!-- Item 2 -->
                        <div class="d-flex justify-content-between align-items-center p-2 rounded bg-light">
                            <div>
                                <div class="fw-medium text-dark">Stretcher Film Plastik</div>
                                <small class="text-muted">Rak B-03</small>
                            </div>
                            <span class="badge bg-warning text-dark rounded-pill">Sisa 5</span>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
