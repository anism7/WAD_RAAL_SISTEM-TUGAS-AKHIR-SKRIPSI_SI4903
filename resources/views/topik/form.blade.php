<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($topik) ? 'Edit Topik Riset' : 'Tambah Topik Riset' }}</title>
    <link rel="stylesheet" href="{{ asset('css/style_topik.css') }}">
</head>
<body>

    <header class="navbar">
        <div class="nav-container">
            <a href="{{ route('topik.index') }}" class="nav-brand">
                <span>iRiset</span>
            </a>
            <nav>
                <ul class="nav-menu">
                    <li><a href="{{ route('topik.index') }}" class="nav-btn">Kembali ke Katalog</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="main-container">
        <div class="form-wrapper">
            <div class="page-header text-center">
                <h1 class="page-title">{{ isset($topik) ? 'Edit Topik Riset' : 'Tambah Topik Riset' }}</h1>
                <p class="form-hint">
                    {{ isset($topik) ? 'Silahkan perbarui detail informasi topik riset di bawah ini.' : 'Isi form di bawah ini untuk menambahkan topik riset baru.' }}
                </p>
            </div>

            <div class="form-card">
                <form method="POST" action="{{ isset($topik) ? route('topik.update', $topik->id) : route('topik.store') }}">
                    @csrf
                    @if(isset($topik))
                        @method('PUT')
                    @endif

                    <div class="form-group">
                        <label for="namaTopik" class="form-label">
                            Nama Topik <span class="required-mark">*</span>
                        </label>
                        <input type="text" name="namaTopik" class="form-control" id="namaTopik" 
                               placeholder="Masukkan nama topik riset" 
                               value="{{ old('namaTopik', $topik->namaTopik ?? '') }}">
                        @error('namaTopik')
                            <span class="text-danger">* {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="rumpunIlmu" class="form-label">
                            Rumpun Ilmu <span class="required-mark">*</span>
                        </label>
                        <input type="text" name="rumpunIlmu" class="form-control" id="rumpunIlmu" 
                               placeholder="Contoh: Rekayasa Perangkat Lunak, Data Science" 
                               value="{{ old('rumpunIlmu', $topik->rumpunIlmu ?? '') }}">
                        @error('rumpunIlmu')
                            <span class="text-danger">* {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="kataKunci" class="form-label">
                            Kata Kunci Penelitian <span class="required-mark">*</span>
                        </label>
                        <input type="text" name="kataKunci" class="form-control" id="kataKunci" 
                               placeholder="Pisahkan dengan tanda koma (contoh: AI, Machine Learning, Web)" 
                               value="{{ old('kataKunci', $topik->kataKunci ?? '') }}">
                        <span class="form-hint">Gunakan tanda koma (,) untuk memisahkan setiap kata kunci.</span>
                        @error('kataKunci')
                            <span class="text-danger">* {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="deskripsi" class="form-label">
                            Deskripsi Topik <span class="required-mark">*</span>
                        </label>
                        <textarea class="form-control" name="deskripsi" id="deskripsi" rows="4" 
                                  placeholder="Tuliskan deskripsi lengkap mengenai topik penelitian...">{{ old('deskripsi', $topik->deskripsi ?? '') }}</textarea>
                        @error('deskripsi')
                            <span class="text-danger">* {{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-actions">
                        <a href="{{ route('topik.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary">
                            {{ isset($topik) ? 'Simpan Perubahan' : 'Tambah Topik' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <footer class="site-footer">
        <p>&copy; 2026 iRiset - Kelompok 11</p>
    </footer>

</body>
</html>