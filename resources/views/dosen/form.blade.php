<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($dosen) ? 'Edit Data Dosen' : 'Tambah Data Dosen' }}</title>
    <link rel="stylesheet" href="{{ asset('css/style_topik.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style_dosen.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="nav-container">
            <a href="{{ route('topik.index') }}" class="nav-brand">
                <span>MySITA</span>
            </a>
            <nav>
                <ul class="nav-menu">
                    <li><a href="{{ route('dosen.index') }}" class="nav-btn">Kembali ke Daftar Dosen</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="main-container">
        <div class="form-wrapper">
            <div class="page-header text-center">
                <h1 class="page-title">{{ isset($dosen) ? 'Edit Data Dosen' : 'Tambah Data Dosen' }}</h1>
                <p class="form-hint">
                    {{ isset($dosen) ? 'Silahkan perbarui data dosen pembimbing di bawah ini.' : 'Isi form di bawah ini untuk menambahkan data dosen pembimbing baru.' }}
                </p>
            </div>

            <div class="form-card">
                @if ($errors->any())
                    <div class="alert alert-danger">Periksa kembali data yang masih salah.</div>
                @endif

                <form method="POST" action="{{ isset($dosen) ? route('dosen.update', $dosen->nidn) : route('dosen.store') }}">
                    @csrf
                    @if(isset($dosen))
                        @method('PUT')
                    @endif

                    <div class="form-group">
                        <label for="nidn" class="form-label">
                            NIDN <span class="required-mark">*</span>
                        </label>
                        <input type="text" name="nidn" class="form-control" id="nidn" maxlength="20"
                               placeholder="Masukkan NIDN"
                               value="{{ old('nidn', $dosen->nidn ?? '') }}"
                               @if(isset($dosen)) readonly @endif>
                        @if(isset($dosen))
                            <span class="form-hint">NIDN tidak dapat diubah.</span>
                        @endif
                        @error('nidn')
                            <span class="text-danger">* {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nama" class="form-label">
                            Nama Lengkap <span class="required-mark">*</span>
                        </label>
                        <input type="text" name="nama" class="form-control" id="nama" maxlength="100"
                               placeholder="Masukkan nama lengkap"
                               value="{{ old('nama', $dosen->nama ?? '') }}">
                        @error('nama')
                            <span class="text-danger">* {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="jabatan" class="form-label">
                            Jabatan Fungsional <span class="required-mark">*</span>
                        </label>
                        <input type="text" name="jabatan" class="form-control" id="jabatan" maxlength="50"
                               placeholder="Contoh: Dosen atau Profesor"
                               value="{{ old('jabatan', $dosen->jabatan ?? '') }}">
                        @error('jabatan')
                            <span class="text-danger">* {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="kepakaran" class="form-label">
                            Kepakaran Riset <span class="required-mark">*</span>
                        </label>
                        <input type="text" name="kepakaran" class="form-control" id="kepakaran" maxlength="100"
                               placeholder="Contoh: Sistem Basis Data"
                               value="{{ old('kepakaran', $dosen->kepakaran ?? '') }}">
                        @error('kepakaran')
                            <span class="text-danger">* {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('dosen.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            {{ isset($dosen) ? 'Simpan Perubahan' : 'Simpan Data' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <footer class="site-footer">
        <p>&copy; 2026 MySITA - Kelompok 11</p>
    </footer>

</body>
</html>
