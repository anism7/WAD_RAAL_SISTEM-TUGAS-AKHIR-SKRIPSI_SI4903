<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Akun - iRiset</title>
    <link rel="stylesheet" href="{{ asset('css/style_topik.css') }}">
</head>
<body>

<div class="auth-wrapper">
    <div class="auth-card">
        <div class="auth-header">
            <h2 class="auth-title">Registrasi Akun</h2>
            <p class="auth-subtitle">Buat akun untuk mengakses katalog riset</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.post') }}" method="POST">
            @csrf
            <div class="form-group">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" id="name" name="name" class="form-control" 
                       placeholder="Masukkan nama lengkap" value="{{ old('name') }}" required>
            </div>

            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="email" id="email" name="email" class="form-control" 
                       placeholder="nama@email.com" value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="role" class="form-label">Role Pengguna</label>
                <select name="role" id="role" class="form-control" required style="cursor: pointer;">
                    <option value="mahasiswa">Mahasiswa</option>
                    <option value="admin">Admin Prodi</option>
                </select>
            </div>

            <div class="form-group">
                <label for="password" class="form-label">Password (min. 6 karakter)</label>
                <input type="password" id="password" name="password" class="form-control" 
                       placeholder="Buat password" required>
            </div>

            <div class="form-group">
                <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" 
                       placeholder="Ulangi password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100" style="margin-top: 10px;">Daftar</button>
        </form>

        <p class="auth-footer">
            Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
        </p>
    </div>
</div>

</body>
</html>