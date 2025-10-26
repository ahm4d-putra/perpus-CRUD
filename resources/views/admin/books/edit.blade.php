@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
<div class="container">
    <div class="form-container">
        <h2>Edit Buku</h2>
        <form action="{{ route('admin.books.update', $book->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label for="title">Judul Buku</label>
                <input type="text" name="title" id="title" class="form-input" value="{{ old('title', $book->title) }}" required>
            </div>
            <div class="form-group">
                <label for="author">Penulis</label>
                <input type="text" name="author" id="author" class="form-input" value="{{ old('author', $book->author) }}" required>
            </div>
            <div class="form-group">
                <label for="category_id">Kategori</label>
                <select name="category_id" id="category_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ $book->category_id == $category->id ? 'selected' : '' }}>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label for="stock">Stok</label>
                <input type="number" name="stock" id="stock" class="form-input" value="{{ old('stock', $book->stock) }}" required>
            </div>
            <div class="form-group">
                <label for="description">Deskripsi</label>
                <textarea name="description" id="description" rows="4" class="form-textarea">{{ old('description', $book->description) }}</textarea>
            </div>
            <div class="form-actions">
                <a href="{{ route('admin.books.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Update Buku</button>
            </div>
        </form>
    </div>
</div>
@endsection