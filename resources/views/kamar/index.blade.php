@extends('layouts.app')

@section('title', 'Data Kamar Kos')

@section('content')
    <h1>Data Kamar Kos</h1>

    <a href="{{ route('kamar.create') }}">+ Tambah Kamar</a>
    <br><br>

    <table>
        <tr>
            <th>No</th>
            <th>Tipe Kamar</th>
            <th>Ukuran</th>
            <th>Harga</th>
            <th>Fasilitas</th>
            <th>Aksi</th>
        </tr>

        @foreach ($kamars as $kamar)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $kamar->tipe_kamar }}</td>
            <td>{{ $kamar->ukuran }}</td>
            <td>Rp{{ number_format($kamar->harga, 0, ',', '.') }}</td>
            <td>{{ $kamar->fasilitas }}</td>
            <td>
                <a href="{{ route('kamar.edit', $kamar) }}">Edit</a> |
                <form action="{{ route('kamar.destroy', $kamar) }}" method="POST" style="display:inline"
                      onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </table>
@endsection