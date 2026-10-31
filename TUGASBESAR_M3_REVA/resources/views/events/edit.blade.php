@extends('layouts.app')

@section('title', 'Edit Event')

@section('content')
    <h1>Edit Event</h1>

    <div class="dua-kolom">
        <div class="kiri">
            <form method="POST" action="{{ route('events.update', $event) }}">
                @csrf
                @method('PUT')
                @include('events._form')

                <button class="tombol" type="submit">Simpan Perubahan</button>
                <a class="tombol tombol-abu" href="{{ route('events.show', $event) }}">Batal</a>
            </form>
        </div>

        <div class="kanan">
            <h3>Catatan</h3>
            <p class="catatan">Jika status diubah menjadi Selesai, pendaftaran event ini tidak bisa dibuka lagi.</p>
        </div>
    </div>
@endsection
