@extends('layouts.app')

@section('title', 'Daftar Peminjaman')

@section('content')
<h2>Daftar Transaksi Peminjaman</h2>

<a href="{{ route('borrowings.create') }}">+ Tambah Peminjaman Baru</a>
<br><br>

<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Anggota</th>
            <th>Buku Dipinjam</th>
            <th>Tgl Pinjam</th>
            <th>Tgl Kembali</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($borrowings as $index => $borrowing)
            <tr>
                <td>{{ $borrowings->firstItem() + $index }}</td>
                <td>{{ $borrowing->member?->member_code }} - {{ $borrowing->member?->name ?? '-' }}</td>
                <td>
                    <ul style="margin: 0; padding-left: 18px;">
                        @foreach($borrowing->details as $detail)
                            <li>{{ $detail->book?->title ?? 'Buku dihapus' }}</li>
                        @endforeach
                    </ul>
                </td>
                <td>{{ $borrowing->borrow_date?->format('d/m/Y') }}</td>
                <td>{{ $borrowing->return_date?->format('d/m/Y') }}</td>
                <td>{{ strtoupper($borrowing->status) }}</td>
                <td>
                    <a href="{{ route('borrowings.show', $borrowing->id) }}">Detail</a>
                    @if($borrowing->status === 'borrowed')
                        | 
                        <form action="{{ route('borrowings.return', $borrowing->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit" onclick="return confirm('Konfirmasi pengembalian buku?')">Kembalikan</button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7" align="center">Belum ada transaksi peminjaman.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<br>
{{ $borrowings->links() }}
@endsection