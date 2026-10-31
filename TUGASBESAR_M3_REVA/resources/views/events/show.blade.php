@extends('layouts.app')

@section('title', 'Detail Event')

@section('content')
    <h1>Detail Event</h1>

    <div class="kartu-row">
        <div class="kartu"><b>{{ $event->kapasitas }}</b>Kapasitas</div>
        <div class="kartu"><b>{{ $event->tanggal->translatedFormat('j M') }}</b>{{ $event->tanggal->format('Y') }}</div>
        <div class="kartu"><b>{{ $event->status }}</b>Status</div>
    </div>

    <table class="tabel-detail">
        <tr><th>Nama Event</th><td>{{ $event->nama }}</td></tr>
        <tr><th>Tanggal</th><td>{{ $event->tanggal->translatedFormat('j F Y') }}</td></tr>
        <tr><th>Lokasi</th><td>{{ $event->lokasi }}</td></tr>
        <tr><th>Kapasitas</th><td>{{ $event->kapasitas }} orang</td></tr>
        <tr>
            <th>Status</th>
            <td><span class="lencana lencana-{{ strtolower($event->status) }}">{{ $event->status }}</span></td>
        </tr>
        <tr><th>Deskripsi</th><td>{!! nl2br(e($event->deskripsi)) !!}</td></tr>
    </table>

    <p>
        <a class="tombol" href="{{ route('events.edit', $event) }}">Edit</a>
        <form class="inline" method="POST" action="{{ route('events.destroy', $event) }}"
              onsubmit="return confirm('Yakin hapus event ini?')">
            @csrf
            @method('DELETE')
            <button class="tombol tombol-gelap" type="submit">Hapus Event</button>
        </form>
        <a class="tombol tombol-abu" href="{{ route('events.index') }}">Kembali</a>
    </p>
@endsection
