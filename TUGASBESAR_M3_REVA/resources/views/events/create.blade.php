@extends('layouts.app')

@section('title', 'Tambah Event')

@section('content')
    <h1>Tambah Event</h1>

    <div class="dua-kolom">
        <div class="kiri">
            <form method="POST" action="{{ route('events.store') }}">
                @csrf
                @include('events._form', ['event' => null])

                <button class="tombol" type="submit">Simpan</button>
                <a class="tombol tombol-abu" href="{{ route('events.index') }}">Batal</a>
            </form>
        </div>

        <div class="kanan">
            <h3>Panduan Pengisian</h3>
            <ul class="catatan">
                <li>Nama event dibuat singkat dan jelas.</li>
                <li>Kapasitas adalah jumlah maksimal peserta.</li>
                <li>Pilih <b>Draft</b> jika event belum siap dibuka.</li>
                <li>Pilih <b>Dibuka</b> agar pendaftaran bisa dimulai.</li>
                <li>Pilih <b>Selesai</b> jika event sudah lewat.</li>
            </ul>
        </div>
    </div>
@endsection
