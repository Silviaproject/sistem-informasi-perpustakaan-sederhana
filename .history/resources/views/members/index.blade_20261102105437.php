<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota - Library System</title>
</head>
<body>
    <h1>Library System</h1>
    <nav>
        <a href="{{ route('books.index') }}">Books</a> | 
        <a href="{{ route('categories.index') }}">Categories</a> | 
        <a href="{{ route('members.index') }}">Members</a>
    </nav>
    <hr>

    <h2>Daftar Anggota Perpustakaan</h2>

    @if(session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    <a href="{{ route('members.create') }}">+ Tambah Anggota Baru</a>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Email</th>
                <th>No HP</th>
                <th>Alamat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($members as $index => $member)
                <tr>
                    <td>{{ $members->firstItem() + $index }}</td>
                    <td>{{ $member->member_code }}</td>
                    <td>{{ $member->name }}</td>
                    <td>{{ $member->email }}</td>
                    <td>{{ $member->phone }}</td>
                    <td>{{ $member->address }}</td>
                    <td>
                        <a href="{{ route('members.show', $member->id) }}">Detail</a> |
                        <a href="{{ route('members.edit', $member->id) }}">Edit</a> |
                        <form action="{{ route('members.destroy', $member->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" align="center">Belum ada data anggota.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    @if($members instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <br>
        {{ $members->links() }}
    @endif

    <hr>
    <footer>
        <p>&copy; Library System - S1 Sistem Informasi UNSIKA</p>
    </footer>
</body>
</html>