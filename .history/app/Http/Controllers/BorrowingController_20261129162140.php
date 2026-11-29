<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['member', 'user', 'details.book'])
            ->latest()
            ->paginate(10);

        return view('borrowings.index', compact('borrowings'));
    }

    public function create()
    {
        $members = Member::orderBy('name')->get();
        $books = Book::where('stock', '>', 0)->orderBy('title')->get();

        return view('borrowings.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_id'   => 'required|exists:members,id',
            'borrow_date' => 'required|date',
            'due_date'    => 'required|date|after_or_equal:borrow_date',
            'book_ids'    => 'required|array|min:1',
            'book_ids.*'  => 'exists:books,id',
        ], [
            'member_id.required'   => 'Pilih anggota terlebih dahulu.',
            'borrow_date.required' => 'Tanggal pinjam wajib diisi.',
            'due_date.required'    => 'Tanggal jatuh tempo wajib diisi.',
            'book_ids.required'    => 'Pilih minimal 1 buku untuk dipinjam.',
        ]);

        DB::transaction(function () use ($request) {
            $borrowing = Borrowing::create([
                'user_id'     => Auth::id(),
                'member_id'   => $request->member_id,
                'borrow_date' => $request->borrow_date,
                'due_date'    => $request->due_date,
                'status'      => 'borrowed',
            ]);

            foreach ($request->book_ids as $bookId) {
                BorrowingDetail::create([
                    'borrowing_id' => $borrowing->id,
                    'book_id'      => $bookId,
                    'quantity'     => 1,
                ]);
            }
        });

        return redirect()->route('borrowings.index')
            ->with('success', 'Transaksi peminjaman berhasil dibuat.');
    }

    public function show(Borrowing $borrowing)
    {
        $borrowing->load(['member', 'user', 'details.book']);
        return view('borrowings.show', compact('borrowing'));
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status === 'returned') {
            return redirect()->route('borrowings.index')
                ->with('error', 'Transaksi ini sudah dikembalikan sebelumnya.');
        }

        $borrowing->update([
            'status'      => 'returned',
            'return_date' => now(),
        ]);

        return redirect()->route('borrowings.index')
            ->with('success', 'Buku berhasil dikembalikan.');
    }
}