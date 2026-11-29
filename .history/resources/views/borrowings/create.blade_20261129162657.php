@extends('layouts.app')

@section('title', 'Tambah Peminjaman Baru')

@section('content')
<h2>Form Transaksi Peminjaman</h2>

@if ($errors->any())
    <div style="color: red;">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('borrowings.store') }}" method="POST">
    @csrf
    <div>
        <label for="member_id">Anggota:</label><br>
        <select name="member_id" id="member_id" required>
            <option value="">-- Pilih Anggota --</option>
            @foreach($members as $member)
                <option value="{{ $member->id }}" {{ old('member_id') == $member->id ? 'selected' : '' }}>
                    {{ $member->member_code }} - {{ $member->name }}
                </option>
            @endforeach
        </select>
    </div>
    <br>

    <div>
        <label for="borrow_date">Tanggal Pinjam:</label><br>
        <input type="date" id="borrow_date" name="borrow_date" value="{{ old('borrow_date', date('Y-m-d')) }}" required>
    </div>
    <br>

    <div>
        <label for="due_date">Tanggal Jatuh Tempo:</label><br>
        <input type="date" id="due_date" name="due_date" value="{{ old('due_date', date('Y-m-d', strtotime('+7 days'))) }}" required>
    </div>
    <br>

    <div>
        <label>Pilih Buku yang Dipinjam:</label><br>
        @forelse($books as $book)
            <label style="display:block; margin-top: 4px;">
                <input type="checkbox" name="book_ids[]" value="{{ $book->id }}" {{ in_array($book->id, old('book_ids', [])) ? 'checked' : '' }}>
                {{ $book->title }} (Stok: {{ $book->stock }})
            </label>
        @empty
            <p style="color: red;">Tidak ada buku dengan stok tersedia.</p>
        @endforelse
    </div>
    <br>

    <button type="submit">Simpan Peminjaman</button>
    <a href="{{ route('borrowings.index') }}">Batal</a>
</form>
@endsection