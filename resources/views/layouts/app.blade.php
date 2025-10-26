<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Perpustakaan Digital')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <header class="main-header">
            <h1>📚 Perpustakaan Digital</h1>
            <p class="subtitle">Sekolah Unggul Mandiri dan Berkarakter</p>
            
 @auth
            <!-- NAVBAR DINAMIS -->
            <nav class="main-navbar">
                <ul class="navbar-list">
                    @if(auth()->user()->isAdmin())
                        <!-- Menu untuk Admin -->
                        <li class="navbar-item"><a href="{{ route('admin.categories.index') }}" class="{{ request()->is('admin/categories*') ? 'active' : '' }}">Kelola Kategori</a></li>
                        <li class="navbar-item"><a href="{{ route('admin.books.index') }}" class="{{ request()->is('admin/books*') ? 'active' : '' }}">Kelola Buku</a></li>
                        <li class="navbar-item"><a href="{{ route('admin.borrow.pending') }}" class="{{ request()->is('admin/peminjaman*') ? 'active' : '' }}">Peminjaman</a></li>
                    @else
                        <!-- Menu untuk Guru & Murid -->
                        <li class="navbar-item"><a href="{{ route('catalog') }}" class="{{ request()->is('catalog') ? 'active' : '' }}">Katalog Buku</a></li>
                        <li class="navbar-item"><a href="{{ route('borrow.history') }}" class="{{ request()->is('riwayat') ? 'active' : '' }}">Riwayat Saya</a></li>
                    @endif
                </ul>

                <div class="navbar-right">
                    <span style="color: var(--text-secondary); font-size: 0.9rem;">
                        Halo, {{ auth()->user()->name }}
                    </span>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-secondary" style="padding: 8px 16px; font-size: 0.8rem;">Logout</button>
                    </form>
                </div>
            </nav>
        @endauth

        <!-- Pesan Sukses -->
        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        <!-- Konten Utama -->
        <main>
            @yield('content')
        </main>
    </div>

        </header>

        <!-- Pesan Sukses -->
        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        <!-- Konten Utama -->
        <main>
            @yield('content')
        </main>
    </div>

    <!-- Footer Visi & Misi -->
    <footer class="main-footer">
        <div class="footer-content">
            <h3>Visi & Misi Sekolah</h3>
            <p><strong>VISI</strong></p>
            <p>Menjadi sekolah yang Unggul, Mandiri dan Berkarakter.</p>
            <br>
            <p><strong>MISI</strong></p>
            <ul>
                <li>Meningkatkan kualitas layanan pendidikan yang berdaya saing global.</li>
                <li>Meningkatkan kualitas pelayanan publik dan pengelolaan keuangan yang transparan.</li>
                <li>Meningkatkan kualitas sumber daya manusia yang berprofil Pancasila.</li>
            </ul>
        </div>
    </footer>

    <!-- Script untuk auto-hide notif -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const alert = document.querySelector('.alert');
            if (alert) {
                setTimeout(() => {
                    alert.style.transition = 'opacity 0.5s ease-out';
                    alert.style.opacity = '0';
                    setTimeout(() => alert.remove(), 500);
                }, 5000);
            }
        });
    </script>
</body>
</html>