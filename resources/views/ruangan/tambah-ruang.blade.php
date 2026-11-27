<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Ruangan</title>
    <link rel="stylesheet" href="{{ asset('css/style_topik.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style_ruangan.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="nav-container">
            <a href="{{ route('topik.index') }}" class="nav-brand">
                <span>MySITA</span>
            </a>
            <nav>
                <ul class="nav-menu">
                    <li><a href="{{ route('ruangan.index') }}" class="nav-btn">Kembali ke Data Ruangan</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="main-container">
        <div class="form-wrapper">
            <div class="page-header text-center">
                <h1 class="page-title">Tambah Ruangan</h1>
                <p class="form-hint">Masukkan data ruang dan fasilitas sidang baru di bawah ini.</p>
            </div>

            <div class="form-card">
                @if ($errors->any())
                    <div class="alert alert-danger">Periksa kembali data yang masih salah.</div>
                @endif

                <form method="POST" action="{{ route('ruangan.store') }}">
                    @csrf

                    <div class="form-group">
                        <label for="gedung" class="form-label">
                            Nama Gedung <span class="required-mark">*</span>
                        </label>
                        <input type="text" id="gedung" name="gedung" class="form-control"
                               placeholder="Contoh: Gedung A" maxlength="50"
                               value="{{ old('gedung') }}" required>
                        @error('gedung')
                            <span class="text-danger">* {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="nomor_ruang" class="form-label">
                            Nomor Ruang <span class="required-mark">*</span>
                        </label>
                        <input type="text" id="nomor_ruang" name="nomor_ruang" class="form-control"
                               placeholder="Contoh: A301" maxlength="20"
                               value="{{ old('nomor_ruang') }}" required>
                        @error('nomor_ruang')
                            <span class="text-danger">* {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="kapasitas" class="form-label">
                            Kapasitas Ruangan (Orang) <span class="required-mark">*</span>
                        </label>
                        <input type="number" id="kapasitas" name="kapasitas" class="form-control"
                               min="1" placeholder="Contoh: 30"
                               value="{{ old('kapasitas') }}" required>
                        @error('kapasitas')
                            <span class="text-danger">* {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Fasilitas Proyektor <span class="required-mark">*</span>
                        </label>
                        <div class="radio-options">
                            <label class="radio-label">
                                <input type="radio" name="proyektor" value="Tersedia" {{ old('proyektor', 'Tersedia') === 'Tersedia' ? 'checked' : '' }} required>
                                Tersedia
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="proyektor" value="Tidak Ada" {{ old('proyektor') === 'Tidak Ada' ? 'checked' : '' }}>
                                Tidak Ada
                            </label>
                        </div>
                        @error('proyektor')
                            <span class="text-danger">* {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            Fasilitas PC / Komputer <span class="required-mark">*</span>
                        </label>
                        <div class="radio-options">
                            <label class="radio-label">
                                <input type="radio" name="pc" value="Tersedia" {{ old('pc', 'Tersedia') === 'Tersedia' ? 'checked' : '' }} required>
                                Tersedia
                            </label>
                            <label class="radio-label">
                                <input type="radio" name="pc" value="Tidak Ada" {{ old('pc') === 'Tidak Ada' ? 'checked' : '' }}>
                                Tidak Ada
                            </label>
                        </div>
                        @error('pc')
                            <span class="text-danger">* {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="status" class="form-label">
                            Status Ruangan <span class="required-mark">*</span>
                        </label>
                        <select id="status" name="status" class="form-control" required>
                            <option value="Aktif" {{ old('status', 'Aktif') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Nonaktif" {{ old('status') === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                        </select>
                        @error('status')
                            <span class="text-danger">* {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('ruangan.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            Simpan Ruangan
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
