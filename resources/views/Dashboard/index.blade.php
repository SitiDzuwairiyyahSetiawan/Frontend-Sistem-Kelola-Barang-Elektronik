@extends('layouts.app')

@section('title', 'Dashboard Toko Elektronik')
@section('content')
<!-- Topbar -->
<div class="topbar mb-4">
    <div class="page-title">
        <h1>Toko Elektronik Dashboard</h1>
        <p>Manage your electronic products and inventory</p>
    </div>
    
    <div class="user-profile">
        <div class="avatar">TE</div>
        <div>
            <div style="font-weight: 600;">Admin Toko</div>
            <div style="font-size: 0.85rem; color: var(--gray-medium);">Administrator</div>
        </div>
    </div>
</div>

<!-- Stats Cards -->
<div class="cards-grid">
    <div class="card">
        <div class="card-header">
            <div class="card-title">Total Barang</div>
            <div class="card-icon">
                <i class="fas fa-boxes"></i>
            </div>
        </div>
        <div class="card-value" id="totalBarang">{{ $stats['total'] ?? 0 }}</div>
        <div class="card-change">
            <i class="fas fa-check-circle"></i> Data terhubung ke API
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Total Nilai Stok</div>
            <div class="card-icon" style="background-color: rgba(6, 214, 160, 0.1); color: var(--success-color);">
                <i class="fas fa-money-bill-wave"></i>
            </div>
        </div>
        <div class="card-value" id="totalNilai">Rp {{ number_format($stats['total_value'] ?? 0, 0, ',', '.') }}</div>
        <div class="card-change">
            <i class="fas fa-arrow-up"></i> Data dari API Lumen
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Kategori Barang</div>
            <div class="card-icon" style="background-color: rgba(255, 209, 102, 0.1); color: #e6b400;">
                <i class="fas fa-tags"></i>
            </div>
        </div>
        <div class="card-value" id="totalKategori">{{ $stats['categories'] ?? 0 }}</div>
        <div class="card-change negative">
            <i class="fas fa-minus"></i> Semua tersedia
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <div class="card-title">Rata-rata Harga</div>
            <div class="card-icon" style="background-color: rgba(239, 71, 111, 0.1); color: var(--danger-color);">
                <i class="fas fa-chart-line"></i>
            </div>
        </div>
        <div class="card-value" id="rataHarga">Rp {{ number_format($stats['average_price'] ?? 0, 0, ',', '.') }}</div>
        <div class="card-change">
            <i class="fas fa-arrow-up"></i> Produk premium
        </div>
    </div>
</div>

<!-- Table Section -->
<div class="table-container">
    <div class="table-header">
        <div class="table-title">Data Barang Elektronik</div>
        <div class="table-actions">
            <div class="search-bar">
                <i class="fas fa-search"></i>
                <input type="text" placeholder="Cari barang elektronik..." id="searchInput" onkeyup="filterTable()">
            </div>
            <a href="{{ route('dashboardcreate') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Barang
            </a>
        </div>
    </div>

    <div class="table-wrapper">
        <table class="table table-hover" id="productsTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Barang</th>
                    <th>Kategori</th>
                    <th>Satuan</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tableBody">
                @forelse($data as $index => $barang)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>
                        <div class="product-name">{{ $barang['nama_barang'] }}</div>
                        <div class="product-category">{{ Str::limit($barang['deskripsi'] ?? $barang['deskripsi'] ?? '', 50) }}</div>
                    </td>
                    <td>
                        <span class="badge bg-info">{{ $barang['kategori_barang'] }}</span>
                    </td>
                    <td>{{ $barang['satuan'] }}</td>
                    <td class="product-price">Rp {{ number_format($barang['harga'], 0, ',', '.') }}</td>
                    <td><span class="status-badge status-active">Tersedia</span></td>
                    <td>
                        <div class="action-buttons">
                            <button type="button" class="action-btn edit-btn" title="Detail" 
                                    data-bs-toggle="modal" data-bs-target="#detailModal{{ $barang['id'] }}">
                                <i class="fas fa-eye"></i>
                            </button>
                            <a href="{{ route('dashboardedit', $barang['id']) }}" class="action-btn edit-btn" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('dashboardestroy', $barang['id']) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="action-btn delete-btn" title="Delete" 
                                        onclick="return confirm('Yakin hapus barang ini?')">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>

                <!-- Modal Detail -->
                <div class="modal fade" id="detailModal{{ $barang['id'] }}" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header" style="background: var(--primary-color); color: white;">
                                <h5 class="modal-title">
                                    <i class="fas fa-info-circle"></i> Detail Barang Elektronik
                                </h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="row">
                                    <div class="col-md-6">
                                        <p><strong>ID:</strong> {{ $barang['id'] }}</p>
                                        <p><strong>Nama Barang:</strong> {{ $barang['nama_barang'] }}</p>
                                        <p><strong>Kategori:</strong> {{ $barang['kategori_barang'] }}</p>
                                        <p><strong>Satuan:</strong> {{ $barang['satuan'] }}</p>
                                    </div>
                                    <div class="col-md-6">
                                        <p><strong>Harga:</strong> Rp {{ number_format($barang['harga'], 0, ',', '.') }}</p>
                                        @if(isset($barang['created_at']))
                                            <p><strong>Dibuat:</strong> {{ date('d-m-Y H:i', strtotime($barang['created_at'])) }}</p>
                                        @endif
                                        @if(isset($barang['updated_at']))
                                            <p><strong>Diupdate:</strong> {{ date('d-m-Y H:i', strtotime($barang['updated_at'])) }}</p>
                                        @endif
                                    </div>
                                </div>
                                <hr>
                                <p><strong>Deskripsi Lengkap:</strong></p>
                                <p>{{ $barang['deskripsi'] ?? $barang['deskripsi'] ?? 'Tidak ada deskripsi' }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <tr>
                    <td colspan="7" style="text-align: center; padding: 3rem; color: var(--gray-medium);">
                        <i class="fas fa-box-open" style="font-size: 2rem; margin-bottom: 1rem; display: block;"></i>
                        Belum ada data barang. 
                        <a href="{{ route('dashboardcreate') }}" class="text-primary">Tambah barang baru</a> untuk memulai.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-info">
        <div id="paginationText">
            Menampilkan {{ count($data) }} data barang
        </div>
        <div>
            <small class="text-muted">Data diambil dari API: http://localhost:8000</small>
        </div>
    </div>
</div>

<!-- API Info Section -->
<div class="author-section mt-4">
    <div class="author-header">
        <div class="author-avatar">TE</div>
        <div class="author-info">
            <h3>Toko Elektronik</h3>
            <p>Dashboard Management Barang Elektronik</p>
        </div>
    </div>

    <div class="author-content">
        <div class="author-item">
            <h4><i class="fas fa-code"></i> API Integration</h4>
            <p>Dashboard terhubung dengan API Lumen untuk manajemen data barang elektronik secara real-time. 
               Semua operasi CRUD dilakukan melalui API endpoint.</p>
        </div>
        
        <div class="author-item">
            <h4><i class="fas fa-sync"></i> Real-time Updates</h4>
            <p>Data akan otomatis diperbarui saat Anda menambah, mengedit, atau menghapus barang melalui Postman atau dashboard ini.</p>
        </div>
    </div>
    
    <div style="margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--gray-light);">
        <h4 style="color: var(--primary-color); margin-bottom: 1rem;">
            <i class="fas fa-link"></i> Koneksi API
        </h4>
        <div style="background: #f8f9fa; padding: 1rem; border-radius: var(--border-radius); font-family: monospace;">
            <div><strong>Base URL:</strong> http://localhost:8000</div>
            <div><strong>Endpoint:</strong> /api/barang</div>
            <div><strong>Methods:</strong> GET, POST, PUT, DELETE</div>
        </div>
        <div style="margin-top: 1rem; display: flex; gap: 1rem;">
            <button class="btn btn-outline" onclick="testApiConnection()">
                <i class="fas fa-plug"></i> Test Koneksi API
            </button>
            <button class="btn btn-outline" onclick="location.reload()">
                <i class="fas fa-sync"></i> Refresh Data
            </button>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Search filter function
    function filterTable() {
        const input = document.getElementById('searchInput');
        const filter = input.value.toLowerCase();
        const table = document.getElementById('productsTable');
        const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');
        
        let visibleCount = 0;
        
        for (let i = 0; i < rows.length; i++) {
            const cells = rows[i].getElementsByTagName('td');
            let showRow = false;
            
            for (let j = 0; j < cells.length; j++) {
                if (cells[j]) {
                    const text = cells[j].textContent || cells[j].innerText;
                    if (text.toLowerCase().indexOf(filter) > -1) {
                        showRow = true;
                        break;
                    }
                }
            }
            
            if (showRow) {
                rows[i].style.display = '';
                visibleCount++;
            } else {
                rows[i].style.display = 'none';
            }
        }
        
        document.getElementById('paginationText').textContent = 
            `Menampilkan ${visibleCount} data barang`;
    }
    
    // Test API connection
    async function testApiConnection() {
        try {
            const response = await fetch('http://localhost:8000/api/barang');
            if (response.ok) {
                showNotification('Koneksi API berhasil!', 'success');
            } else {
                showNotification('API merespons dengan status: ' + response.status, 'error');
            }
        } catch (error) {
            showNotification('Gagal terhubung ke API: ' + error.message, 'error');
        }
    }
    
    // Auto-refresh data every 30 seconds
    setInterval(() => {
        const searchInput = document.getElementById('searchInput');
        if (!searchInput || searchInput.value === '') {
            // Only refresh if not searching
            window.location.reload();
        }
    }, 30000);
</script>
@endsection