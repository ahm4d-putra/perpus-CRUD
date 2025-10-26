@extends('layouts.app')
@section('title', 'Daftar Kategori')
@section('content')
<div class="container">
    <h1>Daftar Kategori</h1>
    <a href="{{ route('admin.categories.create') }}">+ Tambah Kategori</a>
    <table>
        <thead><tr><th>Nama</th><th>Aksi</th></tr></thead>
        <tbody>
            @forelse($categories as $category)
            <tr>
                <td>{{ $category->name }}</td>
                <td>
                    <a href="{{ route('admin.categories.edit', $category) }}">Edit</a>
                    <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="2">Belum ada kategori.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection