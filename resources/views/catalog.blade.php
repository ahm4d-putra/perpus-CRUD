@extends('layouts.app')

@section('title', 'Katalog Buku')

@section('content')
<div class="container">
    <div class="page-header">
        <h2>Katalog Buku</h2>
        <a href="{{ route('borrow.history') }}" class="btn btn-secondary">Lihat Riwayat Saya</a>
    </div>

    <div class="task-grid">
        @forelse($books as $book)
            <div class="task-card">
                <div class="task-card-header">
                    <h3>{{ $book->title }}</h3>
                    <span class="task-status" style="background-color: rgba(99, 179, 237, 0.2); color: var(--accent-color); border: 1px solid var(--accent-color);">
                        Stok: {{ $book->stock }}
                    </span>
                </div>
                <p class="task-description"><strong>Penulis:</strong> {{ $book->author }}</p>
                <p class="task-description"><strong>Kategori:</strong> {{ $book->category->name }}</p>
                @if($book->description)
                    <p class="task-description">{{ Str::limit($book->description, 100) }}</p>
                @endif
                
                <div class="task-card-footer">
                    <!-- Cek apakah user sedang meminjam buku ini -->
                    @if(auth()->user()->borrowings()->where('book_id', $book->id)->where('status', 'approved')->exists())
                        <span style="color: var(--warning-color); font-weight: bold;">Sedang Dipinjam</span>
                    @elseif($book->stock > 0)
                        <form action="{{ route('borrow.store', $book->id) }}" method="POST" onsubmit="return confirm('Ajukan peminjaman buku ini?');">
                            @csrf
                            <button type="submit" class="btn btn-primary">Pinjam</button>
                        </form>
                    @else
                        <span style="color: var(--danger-color); font-weight: bold;">Stok Habis</span>
                    @endif
                </div>
            </div>
        @empty
            <div class="empty-state">
                <div class="empty-state-icon">📚</div>
                <h3>Belum ada buku</h3>
                <p>Admin belum menambahkan buku ke katalog.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection