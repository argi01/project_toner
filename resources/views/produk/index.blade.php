@extends('layout')

@section('content')
<div class="container">
    {{-- Notifikasi Sukses/Gagal (Jika ada) --}}
    @if (session('success'))
        <div class="alert success-alert">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert error-alert">
            {{ session('error') }}
        </div>
    @endif

    <div class="header-section">
        <h1 class="title">Daftar Toner <span class="emoji">🖨️</span></h1>
        <a href="{{ url('/produk/create') }}" class="button primary-button">
            <span class="icon">+</span> Tambah Produk
        </a>
    </div>
    
    <div class="table-responsive">
        <table class="data-table">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Kode</th>
                    <th>Tipe Printer</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th class="action-column">Aksi</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($produk as $p)
                <tr>
                    <td data-label="Nama">{{ $p->nama }}</td>
                    <td data-label="Kode">{{ $p->kode }}</td>
                    <td data-label="Tipe">{{ $p->tipe_printer }}</td>
                    <td data-label="Harga" class="price-cell">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                    <td data-label="Stok" class="stock-cell">{{ $p->stok }}</td>
                    <td data-label="Aksi" class="action-cell">
                        <div class="action-buttons">
                            <a href="{{ url('/produk/'.$p->id.'/edit') }}" class="button edit-button" title="Edit">
                                <span class="icon">✏️</span> Edit
                            </a>
                            <a href="{{ url('/cart/add/'.$p->id) }}" class="button cart-button" title="Tambah ke Keranjang">
                                <span class="icon">🛒</span> Keranjang
                            </a>
                            {{-- Form DELETE dengan konfirmasi JS --}}
                            <form action="{{ url('/produk/'.$p->id) }}" method="POST" class="delete-form" data-product-name="{{ $p->nama }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="button delete-button" title="Hapus">
                                    <span class="icon">🗑️</span> Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="empty-state">Belum ada data produk toner. Silakan tambahkan!</td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

<style>
/* --- CSS Styling Modern & Responsif --- */

:root {
    --primary-color: #3498db; /* Biru terang */
    --secondary-color: #2ecc71; /* Hijau */
    --warning-color: #f39c12; /* Kuning */
    --danger-color: #e74c3c; /* Merah */
    --text-color: #2c3e50; /* Abu-abu gelap */
    --bg-light: #f4f7f6;
    --card-bg: #ffffff;
    --border-color: #ecf0f1;
}

body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background-color: var(--bg-light);
}

.container {
    max-width: 1100px;
    margin: 40px auto;
    padding: 20px;
    background-color: var(--card-bg);
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.08);
}

/* Header Section */
.header-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 25px;
    border-bottom: 2px solid var(--border-color);
    padding-bottom: 15px;
}

.title {
    color: var(--text-color);
    font-size: 1.8rem;
    font-weight: 600;
}

.emoji {
    font-size: 1.5rem;
    margin-left: 5px;
}

/* Buttons */
.button {
    padding: 10px 20px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-flex;
    align-items: center;
    font-size: 0.95rem;
}

.button .icon {
    margin-right: 5px;
}

.primary-button {
    background-color: var(--secondary-color);
    color: white;
}

.primary-button:hover {
    background-color: #27ae60;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(39, 174, 96, 0.3);
}

.action-buttons {
    display: flex;
    gap: 8px; /* Jarak antar tombol aksi */
    flex-wrap: wrap; /* Untuk responsif */
    justify-content: center;
}

.edit-button {
    background-color: var(--warning-color);
    color: white;
    padding: 6px 12px;
}

.edit-button:hover {
    background-color: #d88e0c;
}

.cart-button {
    background-color: var(--primary-color);
    color: white;
    padding: 6px 12px;
}

.cart-button:hover {
    background-color: #2980b9;
}

.delete-button {
    background-color: var(--danger-color);
    color: white;
    padding: 6px 12px;
}

.delete-button:hover {
    background-color: #c0392b;
}

/* Table Styling */
.table-responsive {
    overflow-x: auto;
}

.data-table {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
    margin-top: 15px;
}

.data-table th, .data-table td {
    padding: 15px;
    text-align: left;
    border: none;
}

.data-table thead {
    background-color: var(--primary-color);
    color: white;
}

.data-table th {
    font-weight: 700;
    position: sticky; /* Agar header tetap terlihat saat scroll horizontal */
    top: 0;
}

.data-table tbody tr {
    background-color: var(--card-bg);
    transition: background-color 0.3s ease;
}

.data-table tbody tr:nth-child(even) {
    background-color: var(--bg-light); /* Zebra striping */
}

.data-table tbody tr:hover {
    background-color: #e8f6ff; /* Efek hover */
}

.data-table td {
    border-bottom: 1px solid var(--border-color);
}

.data-table tr:last-child td {
    border-bottom: none;
}

.action-column {
    text-align: center !important;
    width: 250px;
}

.action-cell {
    white-space: nowrap; /* Menjaga tombol aksi agar tidak pindah baris */
    text-align: center;
}

.price-cell {
    font-weight: 600;
    color: var(--primary-color);
}

.stock-cell {
    font-weight: 600;
    color: var(--text-color);
}

.empty-state {
    text-align: center;
    padding: 30px;
    color: #95a5a6;
    font-style: italic;
}

/* Alert Messages (Bonus UX) */
.alert {
    padding: 15px;
    margin-bottom: 20px;
    border-radius: 8px;
    font-weight: 500;
    border: 1px solid transparent;
}

.success-alert {
    background-color: #d4edda;
    color: #155724;
    border-color: #c3e6cb;
}

.error-alert {
    background-color: #f8d7da;
    color: #721c24;
    border-color: #f5c6cb;
}


/* --- Media Queries (Responsif) --- */

@media screen and (max-width: 768px) {
    .container {
        margin: 20px 10px;
        padding: 15px;
    }
    
    .header-section {
        flex-direction: column;
        align-items: stretch;
    }

    .title {
        text-align: center;
        margin-bottom: 15px;
    }

    .primary-button {
        display: block;
        text-align: center;
    }
    
    /* Card View for Mobile */
    .data-table thead {
        display: none; /* Sembunyikan header tabel */
    }

    .data-table, .data-table tbody, .data-table tr, .data-table td {
        display: block;
        width: 100%;
    }

    .data-table tr {
        margin-bottom: 15px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }
    
    .data-table td {
        text-align: right !important;
        padding-left: 50%;
        position: relative;
        border: none;
        border-bottom: 1px dashed var(--border-color);
    }

    .data-table td::before {
        content: attr(data-label); /* Tampilkan label dari data-label */
        position: absolute;
        left: 10px;
        width: 45%;
        padding-right: 10px;
        white-space: nowrap;
        font-weight: 600;
        color: var(--text-color);
        text-align: left;
    }
    
    .action-cell {
        text-align: left !important;
        padding-left: 10px; /* Override padding */
        border-bottom: none;
    }
    
    .action-cell::before {
        content: none; /* Sembunyikan label untuk kolom aksi */
    }

    .action-buttons {
        justify-content: flex-start;
        padding-top: 5px;
        padding-bottom: 5px;
    }
}
</style>

<script>
    // --- JavaScript Interaktif ---

    document.addEventListener('DOMContentLoaded', function () {
        // 1. Konfirmasi Hapus Produk
        const deleteForms = document.querySelectorAll('.delete-form');

        deleteForms.forEach(form => {
            form.addEventListener('submit', function (event) {
                event.preventDefault(); // Mencegah submit default

                const productName = this.getAttribute('data-product-name');
                const isConfirmed = confirm(`Apakah Anda yakin ingin menghapus produk "${productName}"?`);

                if (isConfirmed) {
                    this.submit(); // Lanjutkan submit jika dikonfirmasi
                }
            });
        });

        // 2. Auto-hide Alert Messages (UX Improvement)
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            setTimeout(() => {
                alert.style.opacity = '0';
                setTimeout(() => alert.style.display = 'none', 500); // Tunggu transisi selesai
            }, 5000); // Sembunyikan setelah 5 detik
        });
    });
</script>
@endsection