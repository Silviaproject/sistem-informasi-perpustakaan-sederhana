@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
<h2>Detail Transaksi Peminjaman #{{ $borrowing->id }}</h2>

<table border="1" cellpadding="8" cellspacing="0">
    <tr>
        <th>Kode & Nama Anggota</th>
        <td>{{ $borrowing->member?->member_code }} - {{ $borrowing->member?->name ?? '-' }}</td>
    </tr>
    <tr>
        <th>Petugas yang Melayani</th>
        <td>{{ $borrowing->user?->name ?? '-' }}</td>
    </tr>
    <tr>
        <th>Tanggal Pinjam</th>
        <td>{{ $borrowing->borrow_date?->format('d/m/Y') }}</td>
    </tr>
    <tr>
        <th>Tanggal Jatuh Tempo</th>
        <td>{{ $borrowing->due_date?->format('d/m/Y') }}</td>
    </tr>
    <tr>
        <th>Tanggal Kembali</th>
        <td>{{ $borrowing->return_date ? $borrowing->return_date->format('d/m/Y') : 'Belum dikembalikan' }}</td>
    </tr>
    <tr>
        <th>Status</th>
        <td>{{ strtoupper($borrowing->status) }}</td>
    </tr>
</table>

<h3>Daftar Buku yang Dipinjam</h3>
<table border="1" cellpadding="8" cellspacing="0">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul Buku</th>
            <th>Jumlah</th>
        </tr>
    </thead>
    <tbody>
        @foreach($borrowing->details as $index => $detail)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $detail->book?->title ?? 'Buku dihapus' }}</td>
                <td>{{ $detail->quantity }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<br>
<a href="{{ route('borrowings.index') }}">Kembali</a>
@endsection