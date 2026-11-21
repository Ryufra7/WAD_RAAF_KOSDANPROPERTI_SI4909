
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Staff Kos</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        .btn-tambah-baru {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: #F564A9;
            color: white;
            padding: 12px 20px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: bold;
            margin: 10px 0 20px;
            transition: 0.3s;
        }

        .btn-tambah-baru:hover {
            background-color: #533B4D;
            transform: translateY(-2px);
        }

        .btn-dashboard {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background-color: #533B4D;
            color: white;
            padding: 12px 20px;
            border-radius: 9px;
            text-decoration: none;
            font-weight: bold;
            margin-top: 20px;
            transition: 0.3s;
        }

        .btn-dashboard:hover {
            background-color: #F564A9;
            transform: translateY(-2px);
        }

        .btn-icon {
            font-size: 18px;
        }
    </style>
</head>
<body>

    <div class="container">

        <h1>Data Housekeeper dan Staff Kos</h1>

        <p class="deskripsi">
            Berikut adalah data housekeeper dan staff kos.
        </p>

        @if (Auth::user()->role === 'admin')
            <a href="/create" class="btn-tambah-baru">
                <span class="btn-icon">＋</span>
                Tambah Data Staff
            </a>
        @endif

        @if (session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Staff</th>
                        <th>No HP</th>
                        <th>Area</th>
                        <th>Tugas</th>

                        @if (Auth::user()->role === 'admin')
                            <th>Aksi</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @foreach ($staff as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>{{ $item->hp }}</td>
                        <td>{{ $item->area }}</td>
                        <td>{{ $item->tugas }}</td>

                        @if (Auth::user()->role === 'admin')
                            <td class="aksi">
                                <a href="/edit/{{ $item->id }}" class="btn-edit">
                                    Edit
                                </a>

                                <form action="/hapus/{{ $item->id }}" method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-hapus">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <a href="/dashboard" class="btn-dashboard">
            <span class="btn-icon">⌂</span>
            Kembali ke Dashboard
        </a>

    </div>

</body>
</html>
