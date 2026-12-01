<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Produk | CemalCemil</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <style>
        body {
            background: #f6f7fb;
            font-family: 'Segoe UI', sans-serif;
        }
        .form-card {
            max-width: 700px;
            margin: 45px auto;
            background: white;
            padding: 35px;
            border-radius: 20px;
            box-shadow: 0 5px 25px rgba(30,20,60,.06);
        }
        .icon {
            width: 55px;
            height: 55px;
            display: grid;
            place-items: center;
            background: #eee8ff;
            color: #7453d6;
            border-radius: 15px;
            font-size: 23px;
        }
        .form-control {
            padding: 13px;
            border-radius: 10px;
        }
        .btn-purple {
            background: #7453d6;
            color: white;
            border: 0;
            border-radius: 10px;
            padding: 12px 22px;
        }
        .btn-purple:hover {
            background: #5e3dbd;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="form-card">

        <div class="icon mb-3">
            <i class="fa-solid fa-box-open"></i>
        </div>

        <h3 class="fw-bold">Tambah Produk Baru</h3>
        <p class="text-secondary mb-4">
            Lengkapi informasi berikut untuk menambahkan produk ke toko.
        </p>

        @if($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data!</strong>
                <ul class="mb-0 mt-2">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('produk.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="form-label fw-semibold">Nama Produk</label>
                <input type="text" name="nama_produk"
                    class="form-control @error('nama_produk') is-invalid @enderror"
                    value="{{ old('nama_produk') }}"
                    placeholder="Contoh: Abon Daging Sapi"
                    maxlength="255" required>
                @error('nama_produk')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Harga Produk</label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" name="harga"
                        class="form-control @error('harga') is-invalid @enderror"
                        value="{{ old('harga') }}"
                        placeholder="250000" min="0" step="0.01" required>
                    @error('harga')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Jumlah Stok</label>
                <input type="number" name="stok"
                    class="form-control @error('stok') is-invalid @enderror"
                    value="{{ old('stok') }}"
                    placeholder="Masukkan jumlah stok"
                    min="0" required>
                @error('stok')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2 flex-wrap mt-4">
                <button type="submit" class="btn btn-purple">
                    <i class="fa-solid fa-floppy-disk me-2"></i>
                    Simpan Produk
                </button>

                <a href="{{ route('produk.index') }}"
                   class="btn btn-light border rounded-3 px-4">
                    Kembali
                </a>
            </div>
        </form>

    </div>
</div>

</body>
</html>
