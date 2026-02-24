@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Buku</title>

    <!-- Bootstrap (biar rapi, optional) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header">
            <strong>Tambah Buku</strong>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('buku.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="mb-2">
                    <input class="form-control" name="kode" placeholder="Kode Buku" required>
                </div>

                <div class="mb-2">
                    <input class="form-control" name="judul" placeholder="Judul" required>
                </div>

                <div class="mb-2">
                    <input class="form-control" name="pengarang" placeholder="Pengarang" required>
                </div>

                <div class="mb-2">
                    <input class="form-control" name="penerbit" placeholder="Penerbit" required>
                </div>

                <div class="mb-2">
                    <input class="form-control" name="tahun" placeholder="Tahun" required>
                </div>

                <div class="mb-3">
                    <input class="form-control" type="file" name="cover" required>
                </div>

                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
