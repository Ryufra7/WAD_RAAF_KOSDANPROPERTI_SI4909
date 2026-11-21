@extends('layouts.app')

@section('title', 'Edit Kamar')

@section('content')
    <h1>Edit Data Kamar</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('kamar.update', $kamar) }}" method="POST">
        @csrf
        @method('PUT')

        <label>Tipe Kamar</label><br>
        <input type="text" name="tipe_kamar" value="{{ old('tipe_kamar', $kamar->tipe_kamar) }}">

        <br><br>

        <label>Ukuran Kamar</label><br>
        <input type="text" name="ukuran" value="{{ old('ukuran', $kamar->ukuran) }}">

        <br><br>

        <label>Harga Sewa</label><br>
        <input type="number" name="harga" value="{{ old('harga', $kamar->harga) }}">

        <br><br>

        <label>Fasilitas</label><br>
        <input type="text" name="fasilitas" value="{{ old('fasilitas', $kamar->fasilitas) }}">

        <br><br>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('kamar.index') }}" style="margin-left: 10px;">Batal</a>
    </form>
@endsection