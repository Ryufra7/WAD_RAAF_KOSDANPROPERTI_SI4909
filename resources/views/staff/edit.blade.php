
<!DOCTYPE html>
<html>
<head>
    <title>Edit Data Staff</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="container">

        <h1>Edit Data Staff</h1>

        <p>Silakan ubah data staff di bawah ini.</p>

        <form action="/update/{{ $staff->id }}" method="POST">
            @csrf
            @method('PUT')

            <label>Nama Staff:</label>
            <input type="text" name="nama" value="{{ $staff->nama }}" required>

            <label>No HP:</label>
            <input type="text" name="hp" value="{{ $staff->hp }}" required>

            <label>Area:</label>
            <select name="area" required>
                <option value="Lantai 1" @selected($staff->area == 'Lantai 1')>Lantai 1</option>
                <option value="Lantai 2" @selected($staff->area == 'Lantai 2')>Lantai 2</option>
                <option value="Dapur" @selected($staff->area == 'Dapur')>Dapur</option>
                <option value="Parkir" @selected($staff->area == 'Parkir')>Parkir</option>
            </select>

            <label>Tugas:</label>
            <textarea name="tugas" required>{{ $staff->tugas }}</textarea>

            <input type="submit" value="Simpan Perubahan">

        </form>

        <br>
        <a href="/">Kembali</a>

    </div>

</body>
</html>
