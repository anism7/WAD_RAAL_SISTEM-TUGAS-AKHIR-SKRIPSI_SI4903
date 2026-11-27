<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $mahasiswa->exists ? 'Edit Data Mahasiswa' : 'Tambah Data Mahasiswa' }}</title>
    <link rel="stylesheet" href="{{ asset('css/style_topik.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style_mhs.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="nav-container">
            <a href="{{ route('topik.index') }}" class="nav-brand">
                <span>MySITA</span>
            </a>
            <nav>
                <ul class="nav-menu">
                    <li><a href="{{ route('mahasiswa.index') }}" class="nav-btn">Kembali ke Data Mahasiswa</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="main-container">
        <div class="form-wrapper">
            <div class="page-header text-center">
                <h1 class="page-title">{{ $mahasiswa->exists ? 'Edit Data Mahasiswa' : 'Tambah Data Mahasiswa' }}</h1>
                <p class="form-hint">
                    {{ $mahasiswa->exists ? 'Silahkan perbarui data mahasiswa di bawah ini.' : 'Isi form di bawah ini untuk menambahkan data mahasiswa baru.' }}
                </p>
            </div>

            <div class="form-card">
                @if ($errors->any())
                    <div class="alert alert-danger">Periksa kembali data yang masih salah.</div>
                @endif

                <form method="POST" action="{{ $mahasiswa->exists ? route('mahasiswa.update', $mahasiswa->nim) : route('mahasiswa.store') }}">
                    @csrf
                    @if ($mahasiswa->exists)
                        @method('PUT')
                    @endif

                    <div class="form-group">
                        <label for="nama" class="form-label">
                            Nama Mahasiswa <span class="required-mark">*</span>
                        </label>
                        <input type="text" name="nama" id="nama" class="form-control" maxlength="100"
                               placeholder="Masukkan nama lengkap mahasiswa"
                               value="{{ old('nama', $mahasiswa->nama) }}" required>
                        @error('nama')
                            <span class="text-danger">* {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nim" class="form-label">
                            NIM <span class="required-mark">*</span>
                        </label>
                        <input type="text" name="nim" id="nim" class="form-control" maxlength="20"
                               placeholder="Masukkan Nomor Induk Mahasiswa"
                               value="{{ old('nim', $mahasiswa->nim) }}"
                               @if($mahasiswa->exists) readonly @endif required>
                        @if($mahasiswa->exists)
                            <span class="form-hint">NIM sebagai identitas utama tidak dapat diubah.</span>
                        @endif
                        @error('nim')
                            <span class="text-danger">* {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label for="angkatan" class="form-label">
                                Angkatan <span class="required-mark">*</span>
                            </label>
                            <input type="number" name="angkatan" id="angkatan" class="form-control"
                                   min="2000" max="2100" placeholder="Contoh: 2024"
                                   value="{{ old('angkatan', $mahasiswa->angkatan) }}" required>
                            @error('angkatan')
                                <span class="text-danger">* {{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="sks" class="form-label">
                                SKS Lulus <span class="required-mark">*</span>
                            </label>
                            <input type="number" name="sks" id="sks" class="form-control"
                                   min="0" max="200" placeholder="Contoh: 110"
                                   value="{{ old('sks', $mahasiswa->sks) }}" required>
                            @error('sks')
                                <span class="text-danger">* {{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group full-width">
                            <label for="status" class="form-label">
                                Status Keaktifan <span class="required-mark">*</span>
                            </label>
                            <select name="status" id="status" class="form-control" required>
                                <option value="" disabled @selected(!old('status', $mahasiswa->status))>-- Pilih Status Keaktifan --</option>
                                @foreach (['Aktif', 'Non-Aktif', 'Cuti'] as $st)
                                    <option value="{{ $st }}" @selected(old('status', $mahasiswa->status) === $st)>{{ $st }}</option>
                                @endforeach
                            </select>
                            @error('status')
                                <span class="text-danger">* {{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            {{ $mahasiswa->exists ? 'Simpan Perubahan' : 'Simpan Data' }}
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
