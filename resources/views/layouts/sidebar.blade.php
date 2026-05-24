<!-- SIDEBAR Hijau Muda -->
<div class="sidebar">
    <h2>
        <i class="fas fa-boxes"></i>
        <span>GudangLog</span>
    </h2>

    <!-- Dashboard -->
    <a href="{{ url('/') }}">
        <i class="fas fa-tachometer-alt"></i>
        <span>Dashboard</span>
    </a>

    <!-- Barang masuk-->
    <a href="{{ route('barang.index') }}">
        <i class="fas fa-box"></i>
        <span>Barang Masuk</span>
    </a>

    <!-- Barang Keluar -->
    <a href="{{ route('barang_keluar.index') }}">
        <i class="fas fa-arrow-up"></i>
        <span>Barang Keluar</span>
    </a>

    <!-- Pengembalian -->
    <a href="{{ route('pengembalian.index') }}">
        <i class="fas fa-undo-alt"></i>
        <span>Pengembalian</span>
    </a>
</div>