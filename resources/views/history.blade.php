@extends('layouts.app')

@section('title', 'Riwayat Peminjaman Saya')

@section('content')
<div class="container">
    <div class="page-header">
        <h2>Riwayat Peminjaman Saya</h2>
        <a href="{{ route('catalog') }}" class="btn btn-primary">Kembali ke Katalog</a>
    </div>

    <div class="task-grid">
        @forelse($borrowings as $borrowing)
            <div class="task-card">
                <div class="task-card-header">
                    <h3>{{ $borrowing->book->title }}</h3>
                    <span class="task-status {{ $borrowing->status == 'approved' ? 'status-completed' : ($borrowing->status == 'rejected' ? 'status-pending' : 'status-pending') }}">
                        {{ ucfirst($borrowing->status) }}
                    </span>
                </div>
                <p class="task-description"><strong>Tanggal Pengajuan:</strong> {{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d M Y') }}</p>
                @if($borrowing->return_date)
                    <p class="task-description"><strong>Tanggal Dikembalikan:</strong> {{ \Carbon\Carbon::parse($borrowing->return_date)->format('d M Y') }}</p>
                @endif
                @if($borrowing->notes)
                    <p class="task-description"><strong>Catatan:</strong> {{ $borrowing->notes }}</p>
                @endif
            </div>
        @empty
            <div class="empty-state">
                <div class="empty-state-icon">📚</div>
                <h3>Belum Ada Riwayat</h3>
                <p>Anda belum pernah meminjam buku.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection