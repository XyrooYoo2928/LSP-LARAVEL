<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Buku</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header">
            <strong>Edit Buku</strong>
        </div>

        <div class="card-body">

            {{-- ERROR VALIDATION --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('buku.update', $buku->id) }}"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="mb-2">
                    <input class="form-control"
                           name="kode"
                           value="{{ old('kode', $buku->kode) }}"
                           placeholder="Kode Buku"
                           required>
                </div>

                <div class="mb-2">
                    <input class="form-control"
                           name="judul"
                           value="{{ old('judul', $buku->judul) }}"
                           placeholder="Judul"
                           required>
                </div>

                <div class="mb-2">
                    <input class="form-control"
                           name="pengarang"
                           value="{{ old('pengarang', $buku->pengarang) }}"
                           placeholder="Pengarang"
                           required>
                </div>

                <div class="mb-2">
                    <input class="form-control"
                           name="penerbit"
                           value="{{ old('penerbit', $buku->penerbit) }}"
                           placeholder="Penerbit"
                           required>
                </div>

                <div class="mb-2">
                    <input type="number"
                           class="form-control"
                           name="tahun"
                           value="{{ old('tahun', $buku->tahun) }}"
                           placeholder="Tahun (4 digit)"
                           min="1000"
                           max="9999"
                           required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Cover Saat Ini</label><br>
                    <img src="{{ asset('cover/'.$buku->cover) }}"
                         width="80"
                         class="img-thumbnail mb-2">
                </div>

                <div class="mb-3">
                    <input class="form-control"
                           type="file"
                           name="cover">
                    <small class="text-muted">Kosongkan jika tidak diganti</small>
                </div>

                <button class="btn btn-warning">Update</button>
                <a href="{{ route('buku.index') }}" class="btn btn-secondary">Kembali</a>
            </form>

        </div>
    </div>
</div>

</body>
</html>
