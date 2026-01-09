@extends('layouts.app')

@section('title', 'Edit Data Barang')
@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header" style="background: linear-gradient(135deg, var(--warning-color), #ff9d00); color: white;">
                <h4 class="mb-0">
                    <i class="fas fa-edit"></i> Edit Data Barang Elektronik
                </h4>
            </div>
            <div class="card-body">
                <form action="{{ route('dashboardupdate', $data['id']) }}" method="POST" id="editProductForm">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label for="nama_barang" class="form-label">
                                <i class="fas fa-cube"></i> Nama Barang
                            </label>
                            <input type="text" class="form-control" id="nama_barang" name="nama_barang" 
                                   value="{{ $data['nama_barang'] }}" required>
                        </div>
                        
                        <div class="col-md-4 mb-3">
                            <label for="kategori_barang" class="form-label">
                                <i class="fas fa-tags"></i> Kategori Barang
                            </label>
                            <select class="form-select" id="kategori_barang" name="kategori_barang" required>
                                <option value="Smartphone" {{ $data['kategori_barang'] == 'Smartphone' ? 'selected' : '' }}>Smartphone</option>
                                <option value="Laptop" {{ $data['kategori_barang'] == 'Laptop' ? 'selected' : '' }}>Laptop</option>
                                <option value="Laptop Gaming" {{ $data['kategori_barang'] == 'Laptop Gaming' ? 'selected' : '' }}>Laptop Gaming</option>
                                <option value="Monitor" {{ $data['kategori_barang'] == 'Monitor' ? 'selected' : '' }}>Monitor</option>
                                <option value="Kamera" {{ $data['kategori_barang'] == 'Kamera' ? 'selected' : '' }}>Kamera</option>
                                <option value="Aksesoris" {{ $data['kategori_barang'] == 'Aksesoris' ? 'selected' : '' }}>Aksesoris</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="satuan" class="form-label">
                                <i class="fas fa-box"></i> Satuan
                            </label>
                            <select class="form-select" id="satuan" name="satuan" required>
                                <option value="unit" {{ $data['satuan'] == 'unit' ? 'selected' : '' }}>Unit</option>
                                <option value="pcs" {{ $data['satuan'] == 'pcs' ? 'selected' : '' }}>Pcs</option>
                                <option value="set" {{ $data['satuan'] == 'set' ? 'selected' : '' }}>Set</option>
                                <option value="pasang" {{ $data['satuan'] == 'pasang' ? 'selected' : '' }}>Pasang</option>
                                <option value="buah" {{ $data['satuan'] == 'buah' ? 'selected' : '' }}>Buah</option>
                            </select>
                        </div>
                        
                        <div class="col-md-8 mb-3">
                            <label for="harga" class="form-label">
                                <i class="fas fa-tag"></i> Harga (Rp)
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="harga" name="harga" 
                                       value="{{ $data['harga'] }}" required min="0">
                                <span class="input-group-text">,00</span>
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">
                            <i class="fas fa-align-left"></i> Deskripsi Barang
                        </label>
                        <textarea class="form-control" id="deskripsi" name="deskripsi" 
                                  rows="5" required>{{ $data['deskripsi_barang'] ?? $data['deskripsi'] }}</textarea>
                    </div>

                    <div class="d-flex justify-content-between mt-4 pt-3 border-top">
                        <a href="{{ route('dashboardindex') }}" class="btn btn-secondary">
                            <i class="fas fa-times"></i> Batal
                        </a>
                        <button type="submit" class="btn btn-warning" id="submitBtn" style="background: linear-gradient(135deg, var(--warning-color), #ff9d00); border: none;">
                            <i class="fas fa-save"></i> Update Data
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="alert alert-info mt-3">
            <h6><i class="fas fa-info-circle"></i> Informasi Update Data:</h6>
            <p class="mb-0">
                Data akan diupdate di API Lumen di <strong>http://localhost:8000/api/barang/{{ $data['id'] }}</strong> 
                menggunakan metode PUT. Dashboard akan otomatis menampilkan data terbaru.
            </p>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Form submission feedback
    document.getElementById('editProductForm').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submitBtn');
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memperbarui...';
        submitBtn.disabled = true;
    });
</script>
@endsection