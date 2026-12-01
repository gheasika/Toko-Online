<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CemalCemil | Product Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        body {
            background: #f6f7fb;
            font-family: 'Segoe UI', sans-serif;
            color: #25243a;
        }

        .sidebar {
            width: 245px;
            min-height: 100vh;
            background: #211d38;
            position: fixed;
            top: 0;
            left: 0;
            padding: 28px 18px;
            color: white;
        }

        .brand {
            font-size: 25px;
            font-weight: 800;
            margin-bottom: 45px;
            padding-left: 12px;
        }

        .brand span { color: #aa91ff; }

        .side-link {
            display: block;
            color: #c5c0d9;
            text-decoration: none;
            padding: 14px 15px;
            border-radius: 12px;
            margin-bottom: 8px;
            transition: .2s;
        }

        .side-link:hover, .side-link.active {
            color: white;
            background: #514276;
        }

        .side-link i {
            width: 25px;
            margin-right: 8px;
        }

        .main {
            margin-left: 245px;
            padding: 35px;
        }

        .stat-card {
            background: white;
            border: 0;
            border-radius: 17px;
            padding: 22px;
            box-shadow: 0 4px 20px rgba(30,20,60,.04);
            height: 100%;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: grid;
            place-items: center;
            font-size: 20px;
        }

        .purple { background: #eee8ff; color: #7853d6; }
        .blue { background: #e5f1ff; color: #3785df; }
        .orange { background: #fff0dc; color: #e99b32; }

        .content-card {
            background: white;
            border: 0;
            border-radius: 18px;
            box-shadow: 0 4px 20px rgba(30,20,60,.04);
        }

        .form-control, .form-select {
            border-radius: 10px;
            padding: 11px 14px;
        }

        .btn-purple {
            background: #7453d6;
            color: white;
            border-radius: 10px;
            padding: 11px 18px;
            border: 0;
        }

        .btn-purple:hover {
            background: #5e3dbd;
            color: white;
        }

        .table th {
            color: #88849b;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: .6px;
            padding: 17px 14px;
            background: #faf9fd;
        }

        .table td { padding: 17px 14px; }

        .product-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: inline-grid;
            place-items: center;
            background: #f0ebff;
            color: #7954d5;
            margin-right: 10px;
        }

        .stock-badge {
            border-radius: 20px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 600;
        }

        .stock-safe { background: #e3f8ed; color: #23945b; }
        .stock-low { background: #fff1dc; color: #c17a16; }
        .stock-empty { background: #ffe5e7; color: #d34855; }

        .action-btn {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: inline-grid;
            place-items: center;
            border: 0;
            text-decoration: none;
        }

        .edit-btn { background: #fff3dd; color: #d58b21; }
        .delete-btn { background: #ffe8e9; color: #d94c5b; }

        @media(max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
                padding: 15px;
            }

            .brand { margin-bottom: 12px; }
            .main { margin-left: 0; padding: 20px 14px; }
        }
    </style>
</head>

<body>

<aside class="sidebar">
    <div class="brand">
        <i class="fa-solid fa-bag-shopping"></i>
        Cemal<span>Cemil.</span>
    </div>

    <small class="text-secondary ms-3">MENU UTAMA</small>

    <a href="{{ route('dashboard') }}"
       class="side-link {{ request()->routeIs('dashboard') ? 'active' : '' }} mt-3">
        <i class="fa-solid fa-chart-pie"></i> Dashboard
    </a>

    <a href="{{ route('produk.index') }}"
       class="side-link {{ request()->routeIs('produk.*') ? 'active' : '' }}">
        <i class="fa-solid fa-box"></i> Data Produk
    </a>

    <div class="mt-5 px-3 text-secondary small">
        E-COMMERCE MANAGEMENT
    </div>
    <div class="mt-3 px-3 text-secondary small">
        <i class="fa-solid fa-circle-check me-2"></i> System Online
    </div>
</aside>

<main class="main">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <p class="text-secondary mb-1">
                {{ $halaman === 'dashboard' ? 'Overview / Dashboard' : 'Manajemen / Produk' }}
            </p>
            <h2 class="fw-bold mb-1">
                {{ $halaman === 'dashboard' ? 'Dashboard' : 'Data Produk' }}
            </h2>
            <p class="text-secondary mb-0">
                {{ $halaman === 'dashboard' ? 'Selamat datang di Cemal Cemil!' : 'Kelola seluruh produk toko Cemal Cemil.' }}
            </p>
        </div>

        @if($halaman === 'produk')
            <a href="{{ route('produk.create') }}" class="btn btn-purple">
                <i class="fa-solid fa-plus me-2"></i> Tambah Produk
            </a>
        @endif
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="fa-solid fa-circle-check me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    @if($halaman === 'dashboard')
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-2">Total Produk</p>
                        <h2 class="fw-bold mb-0">{{ $totalProduk }}</h2>
                        <small class="text-secondary">Jenis produk terdaftar</small>
                    </div>
                    <div class="stat-icon purple">
                        <i class="fa-solid fa-boxes-stacked"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-2">Total Stok</p>
                        <h2 class="fw-bold mb-0">{{ number_format($totalStok) }}</h2>
                        <small class="text-secondary">Unit tersedia</small>
                    </div>
                    <div class="stat-icon blue">
                        <i class="fa-solid fa-cubes"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="stat-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-secondary mb-2">Nilai Inventaris</p>
                        <h4 class="fw-bold mb-0">
                            Rp {{ number_format($nilaiInventaris, 0, ',', '.') }}
                        </h4>
                        <small class="text-secondary">Harga x jumlah stok</small>
                    </div>
                    <div class="stat-icon orange">
                        <i class="fa-solid fa-wallet"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>
    @endif

    @if($halaman === 'produk')
    <div class="content-card p-3 p-md-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <div>
                <h5 class="fw-bold mb-1">Daftar Produk</h5>
                <small class="text-secondary">Kelola seluruh inventaris toko online.</small>
            </div>
            <span class="badge rounded-pill text-bg-light p-2">
                {{ $totalProduk }} Produk
            </span>
        </div>

        <div class="row g-2 mb-3">
            <div class="col-md-8">
                <div class="input-group">
                    <span class="input-group-text bg-white">
                        <i class="fa-solid fa-magnifying-glass text-secondary"></i>
                    </span>
                    <input type="text" id="searchInput" class="form-control"
                           placeholder="Cari nama produk...">
                </div>
            </div>

            <div class="col-md-4">
                <select id="stockFilter" class="form-select">
                    <option value="all">Semua Stok</option>
                    <option value="available">Stok Tersedia</option>
                    <option value="low">Stok Menipis (1-5)</option>
                    <option value="empty">Stok Habis</option>
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table align-middle" id="productTable">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($produks as $produk)
                    <tr class="product-row"
                        data-name="{{ strtolower($produk->nama_produk) }}"
                        data-stock="{{ $produk->stok }}">

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            <span class="product-icon">
                                <i class="fa-solid fa-box-open"></i>
                            </span>
                            <strong>{{ $produk->nama_produk }}</strong>
                        </td>

                        <td>
                            Rp {{ number_format($produk->harga, 0, ',', '.') }}
                        </td>

                        <td>{{ $produk->stok }} unit</td>

                        <td>
                            @if($produk->stok == 0)
                                <span class="stock-badge stock-empty">Habis</span>
                            @elseif($produk->stok <= 5)
                                <span class="stock-badge stock-low">Menipis</span>
                            @else
                                <span class="stock-badge stock-safe">Tersedia</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('produk.edit', $produk->id) }}"
                               class="action-btn edit-btn" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>

                            <form action="{{ route('produk.destroy', $produk->id) }}"
                                  method="POST" class="d-inline"
                                  onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                @csrf
                                @method('DELETE')

                                <button class="action-btn delete-btn" type="submit"
                                        title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <i class="fa-solid fa-box-open fa-3x text-secondary mb-3"></i>
                            <p class="text-secondary mb-0">Belum ada produk.</p>
                        </td>
                    </tr>
                @endforelse

                    <tr id="emptySearch" style="display:none">
                        <td colspan="6" class="text-center py-4 text-secondary">
                            Produk tidak ditemukan.
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between flex-wrap text-secondary small">
            <span>Menampilkan <span id="visibleCount">{{ $totalProduk }}</span> produk</span>
            <span>CemalCemil Product Management</span>
        </div>

    </div>
    @endif

    <footer class="text-center text-secondary small mt-4">
        © {{ date('Y') }} CemalCemil. Product Management System.
    </footer>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    const searchInput = document.getElementById('searchInput');
    const stockFilter = document.getElementById('stockFilter');

    if (searchInput && stockFilter) {
        const rows = document.querySelectorAll('.product-row');
        const emptySearch = document.getElementById('emptySearch');
        const visibleCount = document.getElementById('visibleCount');

        function filterProducts() {
        const keyword = searchInput.value.toLowerCase();
        const filter = stockFilter.value;
        let visible = 0;

        rows.forEach(row => {
            const name = row.dataset.name;
            const stock = Number(row.dataset.stock);

            let matchName = name.includes(keyword);
            let matchStock = true;

            if (filter === 'available') matchStock = stock > 5;
            if (filter === 'low') matchStock = stock >= 1 && stock <= 5;
            if (filter === 'empty') matchStock = stock === 0;

            const show = matchName && matchStock;
            row.style.display = show ? '' : 'none';

            if (show) visible++;
        });

        visibleCount.textContent = visible;
        emptySearch.style.display =
            (rows.length > 0 && visible === 0) ? '' : 'none';
    }

        searchInput.addEventListener('input', filterProducts);
        stockFilter.addEventListener('change', filterProducts);
    }
</script>

</body>
</html>
