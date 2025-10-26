@extends('layouts.app')

@section('title', 'Tambah Kategori Baru')

@section('content')
<div class="container">
    <div class="form-container">
        <h2>Tambah Kategori Baru</h2>
        <form action="{{ route('admin.categories.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label for="name">Nama Kategori</label>
                <input type="text" name="name" id="name" class="form-input" placeholder="Misal: Fiksi, Teknologi, dll." required>
                @error('name')
                    <p class="error-message">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label for="description">Deskripsi (Opsional)</label>
                <textarea name="description" id="description" rows="4" class="form-textarea" placeholder="Tambahkan deskripsi singkat tentang kategori ini."></textarea>
            </div>

            <div class="form-actions">
                <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan Kategori</button>
            </div>
        </form>
    </div>
</div>
@endsection