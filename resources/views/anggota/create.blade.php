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
    <title>Tambah Anggota</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header">
            <strong>Tambah Anggota</strong>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('anggota.store') }}">
                @csrf

                <div class="mb-2">
                    <input class="form-control"
                           name="nis"
                           placeholder="NIS"
                           value="{{ old('nis') }}"
                           required>
                </div>

                <div class="mb-2">
                    <input class="form-control"
                           name="name"
                           placeholder="Nama Lengkap"
                           value="{{ old('name') }}"
                           required>
                </div>

                <div class="mb-2">
                    <input class="form-control"
                           name="kelas"
                           placeholder="Kelas"
                           value="{{ old('kelas') }}"
                           required>
                </div>

                <div class="mb-2">
                    <input class="form-control"
                           name="jurusan"
                           placeholder="Jurusan"
                           value="{{ old('jurusan') }}"
                           required>
                </div>

                <div class="mb-2">
                    <input type="email"
                           class="form-control"
                           name="email"
                           placeholder="Email"
                           value="{{ old('email') }}"
                           required>
                </div>

                <div class="mb-2">
                    <select name="role" class="form-select" required>
                        <option value="siswa" selected>Siswa</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>

                <div class="mb-2">
                    <input type="password"
                           class="form-control"
                           name="password"
                           placeholder="Password"
                           required>
                </div>

                <div class="mb-3">
                    <input type="password"
                           class="form-control"
                           name="password_confirmation"
                           placeholder="Konfirmasi Password"
                           required>
                </div>

                <button class="btn btn-primary">Simpan</button>
                <a href="{{ route('anggota.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>
        </div>
    </div>
</div>

</body>
</html>
