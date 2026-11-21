@extends('layouts.app')

@section('title', 'Tambah Kamar')

@section('content')
    <h1>Tambah Kamar</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('kamar.store') }}" method="POST">
        @csrf

        <label>Tipe Kamar</label><br>
        <input type="text" name="tipe_kamar" value="{{ old('tipe_kamar') }}" placeholder="Contoh: Standard">

        <br><br>

        <label>Ukuran Kamar</label><br>
        <input type="text" name="ukuran" value="{{ old('ukuran') }}" placeholder="Contoh: 3 x 4 m">

        <br><br>

        <label>Harga Sewa</label><br>
        <input type="number" name="harga" value="{{ old('harga') }}" placeholder="Contoh: 1000000">

        <br><br>

        <label>Fasilitas</label><br>
        <input type="text" name="fasilitas" value="{{ old('fasilitas') }}" placeholder="Contoh: Kasur, Lemari, AC">

        <br><br>

        <button type="submit">Simpan</button>
        <a href="{{ route('kamar.index') }}" style="margin-left: 10px;">Batal</a>
    </form>
@endsection