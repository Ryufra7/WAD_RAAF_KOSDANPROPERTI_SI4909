
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Data Staff</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

    <div class="container form-container">

        <h1>Data Housekeeper dan Staff Kos</h1>

        <p class="deskripsi">Silakan isi data staff di bawah ini.</p>

        <h2 class="judul-form">Tambah Data Staff</h2>

        <form action="/store" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Staff:</label>
                <input type="text" name="nama" placeholder="Masukkan nama staff" required>
            </div>

            <div class="form-group">
                <label>No HP:</label>
                <input type="text" name="hp" placeholder="Masukkan nomor HP" required>
            </div>

            <div class="form-group">
                <label>Area:</label>
                <select name="area" required>
                    <option value="">Pilih Area</option>
                    <option value="Lantai 1">Lantai 1</option>
                    <option value="Lantai 2">Lantai 2</option>
                    <option value="Dapur">Dapur</option>
                    <option value="Parkir">Parkir</option>
                </select>
            </div>

            <div class="form-group">
                <label>Tugas:</label>
                <textarea name="tugas" placeholder="Masukkan tugas staff" required></textarea>
            </div>

            <div class="button-container">
                <button type="submit">Simpan Data</button>
            </div>

        </form>

        <a href="/" class="tombol">Kembali</a>

    </div>

</body>
</html>
