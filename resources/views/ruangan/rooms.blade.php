<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ruang &amp; Fasilitas Sidang</title>
    <link rel="stylesheet" href="{{ asset('css/style_topik.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style_ruangan.css') }}">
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
                    <li><a href="{{ route('home') }}" class="nav-btn">Home</a></li>
                    <li><a href="{{ route('mahasiswa.index') }}" class="nav-btn">Mahasiswa</a></li>
                    <li><a href="{{ route('dosen.index') }}" class="nav-btn">Dosen</a></li>
                    <li><a href="{{ route('ruangan.index') }}" class="active nav-btn">Ruang Sidang</a></li>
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
            <h1 class="page-title">Ruang &amp; Fasilitas Sidang</h1>
            <p class="form-hint">Kelola data ruang ujian dan fasilitas sidang</p>
        </section>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <section class="stats-grid">
            <div class="stat-card">
                <span class="stat-label">Total Ruangan</span>
                <span class="stat-value">{{ $total }}</span>
            </div>

            <div class="stat-card">
                <span class="stat-label">Ruang Aktif</span>
                <span class="stat-value">{{ $aktif }}</span>
            </div>

            <div class="stat-card">
                <span class="stat-label">Memiliki Proyektor</span>
                <span class="stat-value">{{ $proyektor }}</span>
            </div>

            <div class="stat-card">
                <span class="stat-label">Memiliki PC</span>
                <span class="stat-value">{{ $pc }}</span>
            </div>
        </section>

        <section class="action-toolbar">
            <span class="ruang-count">{{ count($ruangan) }} ruangan terdaftar</span>

            @if($isAdmin)
                <div class="btn-action">
                    <a href="{{ route('ruangan.create') }}" class="btn-link">Tambah Ruangan</a>
                </div>
            @endif
        </section>

        <section class="table-wrapper">
            <table class="data-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Gedung</th>
                        <th>Nomor Ruang</th>
                        <th>Kapasitas</th>
                        <th>Proyektor</th>
                        <th>PC</th>
                        <th>Status</th>
                        @if($isAdmin)
                            <th class="col-aksi">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @php($no = 1)
                    @forelse ($ruangan as $row)
                        <tr>
                            <td>{{ $no++ }}</td>
                            <td class="cell-gedung">{{ $row->gedung }}</td>
                            <td class="cell-ruang">{{ $row->nomor_ruang }}</td>
                            <td>{{ $row->kapasitas }} Orang</td>
                            <td>
                                <span class="badge-fasilitas {{ $row->proyektor === 'Tersedia' ? 'badge-tersedia' : 'badge-tidak-ada' }}">
                                    {{ $row->proyektor === 'Tersedia' ? '✓ Tersedia' : '✕ Tidak Ada' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge-fasilitas {{ $row->pc === 'Tersedia' ? 'badge-tersedia' : 'badge-tidak-ada' }}">
                                    {{ $row->pc === 'Tersedia' ? '✓ Tersedia' : '✕ Tidak Ada' }}
                                </span>
                            </td>
                            <td>
                                <span class="badge-ruang-status {{ $row->status === 'Aktif' ? 'badge-status-aktif' : 'badge-status-nonaktif' }}">
                                    {{ $row->status }}
                                </span>
                            </td>
                            @if($isAdmin)
                                <td>
                                    <div class="btn-action">
                                        <a href="{{ route('ruangan.edit', $row->id) }}" class="btn-edit">Edit</a>

                                        <form action="{{ route('ruangan.destroy', $row->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Yakin ingin menghapus ruangan {{ $row->gedung }} - {{ $row->nomor_ruang }}?')" class="btn-hapus">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $isAdmin ? 8 : 7 }}" class="empty-row">Belum ada data ruangan.</td>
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
