@extends('layouts.app')

@section('title', 'Tambah Barang Baru')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header" style="background: var(--primary-color); color: white;">
                <h4 class="mb-0">
                    <i class="fas fa-plus-circle"></i> Form Tambah Barang Elektronik
                </h4>
            </div>
            <div class="card-body">
                <form action="{{ route('dashboardstore') }}" method="POST" id="addProductForm">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="nama_barang" class="form-label">
                                <i class="fas fa-cube"></i> Nama Barang <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control" id="nama_barang" name="nama_barang" 
                                   required placeholder="Contoh: iPhone 15 Pro Max, MacBook Air M2">
                            <div class="form-text">Masukkan nama barang elektronik dengan jelas.</div>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="kategori_barang" class="form-label">
                                <i class="fas fa-tags"></i> Kategori <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="kategori_barang" name="kategori_barang" required>
                                <option value="">Pilih Kategori</option>
                                <option value="Smartphone">Smartphone</option>
                                <option value="Laptop">Laptop</option>
                                <option value="Monitor">Monitor</option>
                                <option value="Kamera">Kamera</option>
                                <option value="Aksesoris">Aksesoris</option>
                                <option value="Elektronik Lainnya">Elektronik Lainnya</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="satuan" class="form-label">
                                <i class="fas fa-box"></i> Satuan <span class="text-danger">*</span>
                            </label>
                            <select class="form-select" id="satuan" name="satuan" required>
                                <option value="unit">Unit</option>
                                <option value="pcs">Pcs</option>
                                <option value="set">Set</option>
                                <option value="pasang">Pasang</option>
                                <option value="buah">Buah</option>
                            </select>
                        </div>
                        
                        <div class="col-md-8 mb-3">
                            <label for="harga" class="form-label">
                                <i class="fas fa-tag"></i> Harga (Rp) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="harga" name="harga" 
                                       required min="0" placeholder="Contoh: 23500000">
                                <span class="input-group-text">,00</span>
                            </div>
                            <div class="form-text">Masukkan harga tanpa titik.</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">
                            <i class="fas fa-align-left"></i> Deskripsi Barang <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" 
                                  rows="5" required placeholder="Deskripsikan spesifikasi dan fitur barang elektronik"></textarea>
                        <div class="form-text">Jelaskan spesifikasi, fitur, dan kondisi barang.</div>
                    </div>

                    <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                        <a href="{{ route('dashboardindex') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                        </a>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-paper-plane"></i> Kirim ke API
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="alert alert-info mt-3">
            <h6><i class="fas fa-info-circle"></i> Informasi Pengiriman Data:</h6>
            <p class="mb-0">
                Data akan dikirim ke API Lumen di <strong>http://localhost:8000/api/barang</strong> 
                menggunakan metode POST. Setelah berhasil, data akan otomatis tampil di dashboard.
            </p>
        </div>
        
        <div class="card mt-3">
            <div class="card-header">
                <h6 class="mb-0"><i class="fas fa-code"></i> Contoh Request Body untuk Postman</h6>
            </div>
            <div class="card-body">
                <pre style="background: #f8f9fa; padding: 1rem; border-radius: 8px; font-size: 0.9rem;">
{
    "nama_barang": "iPhone 15 Pro Max",
    "kategori_barang": "Smartphone",
    "satuan": "unit",
    "harga": 23500000,
    "deskripsi": "Smartphone flagship Apple dengan chip A17 Pro"
}</pre>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Form validation and submission feedback
    document.getElementById('addProductForm').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mengirim...';
        submitBtn.disabled = true;
    });
    
    // Auto-format harga input
    document.getElementById('harga').addEventListener('input', function(e) {
        const value = this.value.replace(/\D/g, '');
        this.value = value;
    });
    
    // Suggest price based on category
    document.getElementById('kategori_barang').addEventListener('change', function(e) {
        const priceInput = document.getElementById('harga');
        const category = this.value;
        
        const priceSuggestions = {
            'Smartphone': '10000000',
            'Laptop': '15000000',
            'Monitor': '5000000',
            'Kamera': '20000000',
            'Aksesoris': '500000'
        };
        
        if (priceSuggestions[category] && !priceInput.value) {
            priceInput.value = priceSuggestions[category];
            priceInput.placeholder = `Contoh: ${parseInt(priceSuggestions[category]).toLocaleString('id-ID')}`;
        }
    });
</script>
@endsection