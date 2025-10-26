@extends('layouts.app')

@section('title', 'Daftar Buku')

@section('content')
<div class="container">
    <div class="page-header">
        <h2>Daftar Buku</h2>
        <a href="{{ route('admin.books.create') }}" class="btn btn-primary">+ Tambah Buku Baru</a>
    </div>

    <table class="task-grid" style="display: table; width: 100%;">
        <thead>
            <tr style="background: var(--card-bg);">
                <th style="padding: 12px;">Judul</th>
                <th style="padding: 12px;">Penulis</th>
                <th style="padding: 12px;">Kategori</th>
                <th style="padding: 12px;">Stok</th>
                <th style="padding: 12px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($books as $book)
                <tr class="task-card" style="display: table-row;">
                    <td style="padding: 12px;">{{ $book->title }}</td>
                    <td style="padding: 12px;">{{ $book->author }}</td>
                    <td style="padding: 12px;">{{ $book->category->name }}</td>
                    <td style="padding: 12px;">{{ $book->stock }}</td>
                    <td style="padding: 12px;">
                        <a href="{{ route('admin.books.edit', $book) }}" class="edit-link">Edit</a>
                        <form action="{{ route('admin.books.destroy', $book) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="submit" class="delete-btn">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" style="text-align: center; padding: 20px;">Belum ada buku.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection