<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="{{ asset('css/style_topik.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style_mhs.css') }}">
</head>
<body>

    @php
      $isAdmin = auth()->user()->role === 'admin';
    @endphp

    <header class="navbar">
        <div class="nav-container">
            <a href="{{ route('home') }}" class="nav-brand">
                <span>MySITA</span>
            </a>
            <nav>
                <ul class="nav-menu">
                    <li><a href="{{ route('home') }}" class="nav-btn">Home</a></li>
                    <li><a href="{{ route('mahasiswa.index') }}" class="active nav-btn">Mahasiswa</a></li>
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
            <h1 class="page-title">Data Mahasiswa</h1>
            <p class="form-hint">Sistem Informasi Tugas Akhir dan Skripsi</p>
        </section>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <section class="action-toolbar">
            <span class="mhs-count">{{ $mahasiswa->count() }} mahasiswa terdaftar</span>

            @if($isAdmin)
                <div class="btn-action">
                    <a href="{{ route('mahasiswa.create') }}" class="btn-link">Tambah Mahasiswa</a>
                </div>
            @endif
        </section>

        <section class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>NIM</th>
                        <th>Nama Lengkap</th>
                        <th>Angkatan</th>
                        <th>SKS Lulus</th>
                        <th>Status Keaktifan</th>
                        @if($isAdmin)
                            <th class="col-aksi">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse ($mahasiswa as $m)
                        @php
                            $badgeClass = match($m->status) {
                                'Aktif' => 'badge-status-aktif',
                                'Cuti' => 'badge-status-cuti',
                                default => 'badge-status-nonaktif',
                            };
                        @endphp
                        <tr>
                            <td class="cell-nim">{{ $m->nim }}</td>
                            <td class="cell-nama">{{ $m->nama }}</td>
                            <td>{{ $m->angkatan }}</td>
                            <td>{{ $m->sks }} SKS</td>
                            <td>
                                <span class="badge-status {{ $badgeClass }}">{{ $m->status }}</span>
                            </td>
                            @if($isAdmin)
                                <td>
                                    <div class="btn-action">
                                        <a href="{{ route('mahasiswa.edit', $m->nim) }}" class="btn-edit">Edit</a>

                                        <form action="{{ route('mahasiswa.destroy', $m->nim) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Yakin ingin menghapus data {{ $m->nama }}?')" class="btn-hapus">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 6 : 5 }}" class="empty-row">Belum ada data mahasiswa.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; 2026 MySITA - Kelompok 11</p>
    </footer>
</body>
</html>
