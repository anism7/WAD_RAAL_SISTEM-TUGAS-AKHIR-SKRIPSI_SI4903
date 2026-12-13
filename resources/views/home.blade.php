<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home - MySITA</title>
    <link rel="stylesheet" href="{{ asset('css/style_topik.css') }}">
</head>
<body>

    @php($isAdmin = auth()->user()->role === 'admin')

    <header class="navbar">
        <div class="nav-container">
            <a href="{{ route('home') }}" class="nav-brand">
                <span>MySITA</span>
            </a>
            <nav>
                <ul class="nav-menu">
                    <li><a href="{{ route('home') }}" class="active nav-btn">Home</a></li>
                    <li><a href="{{ route('mahasiswa.index') }}" class="nav-btn">Mahasiswa</a></li>
                    <li><a href="{{ route('dosen.index') }}" class="nav-btn">Dosen</a></li>
                    <li><a href="{{ route('ruangan.index') }}" class="nav-btn">Ruang Sidang</a></li>
                    <li><a href="{{ route('topik.index') }}" class="nav-btn">Topik Riset</a></li>

                    <li class="user-dropdown">
                        <details class="user-dropdown-details">
                            <summary class="user-dropdown-btn">
                                <span class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                                <span class="user-name">{{ auth()->user()->name }}</span>
                                <span class="dropdown-chevron">▼</span>
                            </summary>

                            <div class="dropdown-menu">
                                <div class="dropdown-header">
                                    <div class="dropdown-user-name">{{ auth()->user()->name }}</div>
                                    <div class="dropdown-user-email">{{ auth()->user()->email }}</div>
                                    <div class="dropdown-user-role">
                                        Role: <span class="badge-role">{{ strtoupper(auth()->user()->role) }}</span>
                                    </div>
                                </div>

                                <form action="{{ route('logout') }}" method="POST" class="dropdown-logout-form">
                                    @csrf
                                    <button type="submit" class="dropdown-logout-btn">
                                        Logout
                                    </button>
                                </form>
                            </div>
                        </details>
                    </li>
                </ul>
            </nav>
        </div>
    </header>

    <main class="main-container">
        <section class="page-header">
            <h1 class="page-title">Halo, {{ auth()->user()->name }}! Selamat Datang di MySITA</h1>
            <p class="form-hint">
                Sistem Informasi Pengelolaan Tugas Akhir, Skripsi, dan Katalog Topik Riset.
            </p>
        </section>

        <section class="action-toolbar">
            <div>
                <span class="badge-role">{{ strtoupper(auth()->user()->role) }}</span>
                <span style="margin-left: 8px; color: var(--text-muted); font-size: 0.92rem;">
                    @if($isAdmin)
                        Anda masuk sebagai Admin Prodi dan dapat mengelola seluruh data akademik pada setiap menu.
                    @else
                        Anda masuk sebagai Mahasiswa dan dapat melihat informasi akademik serta mencari referensi topik riset.
                    @endif
                </span>
            </div>

            <div class="btn-action">
                <a href="{{ route('topik.index') }}" class="btn btn-primary">Jelajahi Topik Riset</a>
            </div>
        </section>

        <section class="topic-grid">
            <article class="topic-card">
                <div class="card-top">
                    <span class="badge-rumpun">Menu 1</span>
                </div>
                <h2 class="card-title">Home</h2>
                <p class="card-description">
                    Halaman beranda utama MySITA yang menampilkan sapaan pengguna, informasi peran akun, serta panduan singkat fungsi setiap halaman pada navbar.
                </p>
                <div class="card-footer">
                    <a href="{{ route('home') }}" class="btn-link">Anda berada di sini</a>
                </div>
            </article>

            <article class="topic-card">
                <div class="card-top">
                    <span class="badge-rumpun">Menu 2</span>
                </div>
                <h2 class="card-title">Mahasiswa</h2>
                <p class="card-description">
                    Menampilkan daftar mahasiswa beserta NIM, angkatan, jumlah SKS lulus, dan status keaktifan (Aktif, Cuti, atau Non-Aktif).
                    {{ $isAdmin ? 'Sebagai Admin, Anda dapat menambah, mengedit, dan menghapus data mahasiswa.' : '' }}
                </p>
                <div class="card-footer">
                    <a href="{{ route('mahasiswa.index') }}" class="btn-link">Buka Data Mahasiswa &rarr;</a>
                </div>
            </article>

            <article class="topic-card">
                <div class="card-top">
                    <span class="badge-rumpun">Menu 3</span>
                </div>
                <h2 class="card-title">Dosen</h2>
                <p class="card-description">
                    Menampilkan daftar dosen pembimbing lengkap dengan NIDN, jabatan fungsional, dan bidang kepakaran riset sebagai referensi bimbingan.
                    {{ $isAdmin ? 'Sebagai Admin, Anda dapat menambah, memperbarui, dan menghapus data dosen.' : '' }}
                </p>
                <div class="card-footer">
                    <a href="{{ route('dosen.index') }}" class="btn-link">Buka Daftar Dosen &rarr;</a>
                </div>
            </article>

            <article class="topic-card">
                <div class="card-top">
                    <span class="badge-rumpun">Menu 4</span>
                </div>
                <h2 class="card-title">Ruang Sidang</h2>
                <p class="card-description">
                    Menampilkan ringkasan statistik serta daftar ruang dan fasilitas sidang (gedung, nomor ruang, kapasitas, ketersediaan proyektor &amp; PC, serta status ruang).
                    {{ $isAdmin ? 'Sebagai Admin, Anda dapat mengelola data ruangan dan fasilitasnya.' : '' }}
                </p>
                <div class="card-footer">
                    <a href="{{ route('ruangan.index') }}" class="btn-link">Buka Ruang Sidang &rarr;</a>
                </div>
            </article>

            <article class="topic-card">
                <div class="card-top">
                    <span class="badge-rumpun">Menu 5</span>
                </div>
                <h2 class="card-title">Topik Riset</h2>
                <p class="card-description">
                    Katalog topik penelitian dan tugas akhir yang dilengkapi rumpun ilmu, deskripsi, kata kunci penelitian, dan fitur pencarian topik.
                    {{ $isAdmin ? 'Sebagai Admin, Anda dapat menambah, mengubah, dan menghapus topik riset.' : '' }}
                </p>
                <div class="card-footer">
                    <a href="{{ route('topik.index') }}" class="btn-link">Buka Topik Riset &rarr;</a>
                </div>
            </article>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; 2026 MySITA - Kelompok 11</p>
    </footer>
</body>
</html>
