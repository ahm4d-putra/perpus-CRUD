@extends('layouts.app')

@section('title', 'Permintaan Peminjaman')

@section('content')
<div class="container">
    <div class="page-header">
        <h2>Permintaan Peminjaman Menunggu Persetujuan</h2>
    </div>

    <div class="task-grid">
        @forelse($pendingBorrowings as $borrowing)
            <div class="task-card" style="border-left: 5px solid var(--warning-color);">
                <div class="task-card-header">
                    <h3>{{ $borrowing->book->title }}</h3>
                    <span class="task-status status-pending">
                        {{ $borrowing->status }}
                    </span>
                </div>
                <p class="task-description"><strong>Peminjam:</strong> {{ $borrowing->user->name }} ({{ $borrowing->user->role }})</p>
                <p class="task-description"><strong>Tanggal Pinjam:</strong> {{ \Carbon\Carbon::parse($borrowing->borrow_date)->format('d M Y') }}</p>
                
                <div class="task-card-footer">
                    <!-- Form untuk menyetujui -->
                    <form action="{{ route('admin.borrow.approve', $borrowing->id) }}" method="POST" style="display:inline;">
                        @csrf
                        <button type="submit" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.8rem;">Setujui</button>
                    </form>

                    <!-- Form untuk menolak -->
                    <form action="{{ route('admin.borrow.reject', $borrowing->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Tolak permintaan ini?');">
                        @csrf
                        <button type="submit" class="btn btn-secondary" style="padding: 6px 12px; font-size: 0.8rem; background: var(--danger-color); color: white;">Tolak</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="empty-state">
                <div class="empty-state-icon">📋</div>
                <h3>Tidak Ada Permintaan Baru</h3>
                <p>Semua permintaan peminjaman sudah diproses.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection