<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Anggota - Library System</title>
</head>
<body>
    <h1>Library System</h1>
    <nav>
        <a href="{{ route('books.index') }}">Books</a> | 
        <a href="{{ route('categories.index') }}">Categories</a> | 
        <a href="{{ route('members.index') }}">Members</a>
    </nav>
    <hr>

    <h2>Edit Data Anggota</h2>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('members.update', $member->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="member_code">Kode Anggota:</label><br>
            <input type="text" id="member_code" name="member_code" value="{{ old('member_code', $member->member_code) }}" required>
        </div>
        <br>
        <div>
            <label for="name">Nama Anggota:</label><br>
            <input type="text" id="name" name="name" value="{{ old('name', $member->name) }}" required>
        </div>
        <br>
        <div>
            <label for="email">Email:</label><br>
            <input type="email" id="email" name="email" value="{{ old('email', $member->email) }}" required>
        </div>
        <br>
        <div>
            <label for="phone">Nomor Telepon:</label><br>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $member->phone) }}" required>
        </div>
        <br>
        <div>
            <label for="address">Alamat:</label><br>
            <textarea id="address" name="address" rows="4" required>{{ old('address', $member->address) }}</textarea>
        </div>
        <br>
        <button type="submit">Update</button>
        <a href="{{ route('members.index') }}">Batal</a>
    </form>

    <hr>
    <footer>
        <p>&copy; Library System - S1 Sistem Informasi UNSIKA</p>
    </footer>
</body>
</html>