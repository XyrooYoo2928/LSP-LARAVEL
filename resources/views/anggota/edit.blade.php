<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Anggota</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow">
        <div class="card-header">
            <strong>Edit Anggota</strong>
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
                  action="{{ route('anggota.update', $user->id) }}">
                @csrf
                @method('PUT')

                <div class="mb-2">
                    <input class="form-control"
                           name="nis"
                           value="{{ old('nis', $user->nis) }}"
                           placeholder="NIS"
                           required>
                </div>

                <div class="mb-2">
                    <input class="form-control"
                           name="name"
                           value="{{ old('name', $user->name) }}"
                           placeholder="Nama Lengkap"
                           required>
                </div>

                <div class="mb-2">
                    <input class="form-control"
                           name="kelas"
                           value="{{ old('kelas', $user->kelas) }}"
                           placeholder="Kelas"
                           required>
                </div>

                <div class="mb-2">
                    <input class="form-control"
                           name="jurusan"
                           value="{{ old('jurusan', $user->jurusan) }}"
                           placeholder="Jurusan"
                           required>
                </div>

                <div class="mb-2">
                    <input type="email"
                           class="form-control"
                           name="email"
                           value="{{ old('email', $user->email) }}"
                           placeholder="Email"
                           required>
                </div>

                <div class="mb-3">
                    <select name="role" class="form-select" required>
                        <option value="siswa" {{ old('role', $user->role) == 'siswa' ? 'selected' : '' }}>
                            Siswa
                        </option>
                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>
                    </select>
                </div>

                <div class="mb-3">
                    <input type="password"
                           class="form-control"
                           name="password"
                           placeholder="Password baru (opsional)">
                    <small class="text-muted">
                        Kosongkan jika tidak ingin mengganti password
                    </small>
                </div>

                <div class="mb-3">
                    <input type="password"
                           class="form-control"
                           name="password_confirmation"
                           placeholder="Konfirmasi Password">
                </div>

                <button class="btn btn-warning">Update</button>
                <a href="{{ route('anggota.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </form>

        </div>
    </div>
</div>

</body>
</html>
