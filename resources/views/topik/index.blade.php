<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Topik Riset</title>
    <link rel="stylesheet" href="{{ asset('css/style_topik.css') }}">
</head>
<body>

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
                    <li><a href="{{ route('ruangan.index') }}" class="nav-btn">Ruang Sidang</a></li>
                    <li><a href="{{ route('topik.index') }}" class="active nav-btn">Topik Riset</a></li>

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
            <h1 class="page-title">Katalog Topik Riset</h1>
        </section>

        <section class="action-toolbar">
            <form action="{{ route('topik.index') }}" method="GET" class="search-form">
                <div class="search-input-wrapper">
                    <input 
                        type="text" 
                        name="q" 
                        class="search-input" 
                        placeholder="Cari berdasarkan nama topik atau kata kunci penelitian..."
                        value="{{ request('q') }}"
                    >
                </div>
                <button type="submit" class="btn btn-primary">Cari</button>
            </form>

            @if(auth()->user()->role === 'admin')
                <div class="btn-action">
                <a href="{{ route('topik.create') }}" class="btn-link">Tambah Topik</a>
                </div>
            @endif
        </section>

        <section class="topic-grid">
            @forelse ($topik as $item)
                <article class="topic-card">
                    <div class="card-top">
                        <span class="badge-rumpun">{{ $item->rumpunIlmu }}</span>
                    </div>
                    <h2 class="card-title">{{ $item->namaTopik }}</h2>
                    <p class="card-description">
                        {!! nl2br(e($item->deskripsi)) !!}
                    </p>
                    <div class="card-footer">
                        <span class="keywords-label">Kata Kunci Penelitian:</span>
                        <div class="tag-list">
                            @foreach (explode(',', $item->kataKunci) as $tag)
                                @if(!empty(trim($tag)))
                                    <span class="tag-item">{{ trim($tag) }}</span>
                                @endif
                            @endforeach
                        </div>

                        @if(auth()->user()->role === 'admin')
                            <div class="action-card">
                                <a href="{{ route('topik.edit', $item->id) }}" class="btn-edit">Edit</a>
                            
                                <form action="{{ route('topik.destroy', $item->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Yakin ingin menghapus topik ini?')" class="btn-hapus">Hapus</button>
                                </form>
                            </div>
                        @endif
                    </div>
                </article>
            @empty
                <p>Belum ada topik riset yang tersedia.</p>
            @endforelse
        </section>
    </main>

    <footer class="site-footer">
        <p>&copy; 2026 MySITA - Kelompok 11</p>
    </footer>
</body>
</html>