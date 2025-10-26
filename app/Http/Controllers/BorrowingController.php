<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use Illuminate\Http\Request;

class BorrowingController extends Controller
{
    // Menampilkan katalog buku untuk user
    public function catalog()
    {
        $books = Book::with('category')->where('stock', '>', 0)->get();
        return view('catalog', compact('books'));
    }

    // Memproses pengajuan peminjaman
    public function borrow(Book $book)
    {
        // Cek apakah stok tersedia
        if ($book->stock <= 0) {
            return redirect()->route('catalog')->with('error', 'Stok buku habis!');
        }

        // Cek apakah user sudah pernah meminjam buku ini dan belum dikembalikan
        $existingBorrowing = auth()->user()->borrowings()
            ->where('book_id', $book->id)
            ->whereIn('status', ['pending', 'approved'])
            ->first();

        if ($existingBorrowing) {
            return redirect()->route('catalog')->with('error', 'Anda sudah memiliki permintaan atau sedang meminjam buku ini.');
        }

        // Buat data peminjaman baru dengan status 'pending'
        Borrowing::create([
            'user_id' => auth()->id(),
            'book_id' => $book->id,
            'borrow_date' => now(),
            'status' => 'pending',
        ]);

        return redirect()->route('catalog')->with('success', 'Permintaan peminjaman berhasil diajukan! Menunggu persetujuan admin.');
    }

    // Menampilkan riwayat peminjaman user yang login
    public function history()
    {
        $borrowings = auth()->user()->borrowings()->with('book')->latest()->get();
        return view('history', compact('borrowings'));
    }

    // --- Method untuk Admin ---

    // Menampilkan daftar permintaan peminjaman yang pending
    public function pendingRequests()
    {
        $pendingBorrowings = Borrowing::with(['user', 'book'])
            ->where('status', 'pending')
            ->latest()
            ->get();
        return view('admin.borrowings.pending', compact('pendingBorrowings'));
    }

    // Menyetujui peminjaman
    public function approve(Borrowing $borrowing)
    {
        $borrowing->update(['status' => 'approved']);
        
        // Kurangi stok buku
        $borrowing->book->decrement('stock');

        return redirect()->route('admin.borrow.pending')->with('success', 'Peminjaman disetujui.');
    }

    // Menolak peminjaman
    public function reject(Borrowing $borrowing)
    {
        $borrowing->update(['status' => 'rejected', 'notes' => 'Ditolak oleh admin.']);
        return redirect()->route('admin.borrow.pending')->with('success', 'Peminjaman ditolak.');
    }
}