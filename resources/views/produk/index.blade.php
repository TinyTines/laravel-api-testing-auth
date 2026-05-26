@extends('layouts.app')

@section('title', 'Daftar Produk - Toko Bangunan Cahaya Maju')

@section('content')

@if(session('success'))
<div class="alert" style="background: rgba(167, 243, 208, 0.8); color: #065F46; border-color: #34D399;">
    {{ session('success') }}
</div>
@endif

@if(auth()->check() && auth()->user()->isAdmin())
<div class="glass-card" style="margin-bottom: 2rem;">
    <h2>Tambah Produk Baru</h2>
    <form action="{{ route('store.produk') }}" method="POST">
        @csrf
        <div style="display: flex; gap: 1rem; flex-wrap: wrap;">
            <div class="form-group" style="flex: 1; min-width: 200px;">
                <label for="nama">Nama Produk</label>
                <input type="text" name="nama" id="nama" required>
            </div>
            <div class="form-group" style="flex: 1; min-width: 200px;">
                <label for="kategori">Kategori</label>
                <input type="text" name="kategori" id="kategori">
            </div>
            <div class="form-group" style="flex: 1; min-width: 100px;">
                <label for="stok">Stok</label>
                <input type="number" name="stok" id="stok" min="0" required style="width: 100%; padding: 1rem 1.25rem; border-radius: 12px; border: 2px solid transparent;">
            </div>
            <div class="form-group" style="flex: 1; min-width: 150px;">
                <label for="harga">Harga</label>
                <input type="number" name="harga" id="harga" min="0" required style="width: 100%; padding: 1rem 1.25rem; border-radius: 12px; border: 2px solid transparent;">
            </div>
        </div>
        <button type="submit" class="btn" style="width: auto; padding: 0.75rem 2rem;">Simpan Produk</button>
    </form>
</div>
@endif

<div class="glass-card">
    <div class="header-actions">
        <h1>Daftar Produk</h1>
        <div style="display: flex; gap: 1rem;">
            <button type="button" class="btn" id="btn-refresh" style="background: #10B981; width: auto; padding: 0.75rem 1.5rem; display: flex; align-items: center; gap: 0.5rem;">
                <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                Refresh Data via API
            </button>
            <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                @csrf
                <button type="submit" class="btn btn-danger">Logout</button>
            </form>
        </div>
    </div>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Harga</th>
                </tr>
            </thead>
            <tbody id="produk-tbody">
                @foreach($produk as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->kategori ?? '-' }}</td>
                    <td>{{ $item->stok }}</td>
                    <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    document.getElementById('btn-refresh').addEventListener('click', function() {
        const btn = this;
        const tbody = document.getElementById('produk-tbody');
        
        // Animasi loading
        btn.innerHTML = 'Loading...';
        btn.style.opacity = '0.7';
        tbody.style.opacity = '0.5';

        // Hit API Endpoint
        fetch('/api/produk')
            .then(response => response.json())
            .then(data => {
                tbody.innerHTML = '';
                data.forEach(item => {
                    const tr = document.createElement('tr');
                    
                    const formattedHarga = new Intl.NumberFormat('id-ID', {
                        style: 'currency',
                        currency: 'IDR',
                        minimumFractionDigits: 0
                    }).format(item.harga).replace('IDR', 'Rp ').trim();

                    tr.innerHTML = `
                        <td>${item.id}</td>
                        <td>${item.nama}</td>
                        <td>${item.kategori || '-'}</td>
                        <td>${item.stok}</td>
                        <td>${formattedHarga}</td>
                    `;
                    tbody.appendChild(tr);
                });
            })
            .catch(error => {
                console.error('Error fetching API:', error);
                alert('Gagal mengambil data dari API!');
            })
            .finally(() => {
                // Kembalikan tombol seperti semula
                btn.innerHTML = `<svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg> Refresh Data via API`;
                btn.style.opacity = '1';
                tbody.style.opacity = '1';
            });
    });
</script>
@endsection