@extends('layouts.app')

@section('title', 'Data Event')

@section('content')
    <h1>Data Event</h1>

    <div class="kartu-row">
        <div class="kartu"><b>{{ $ringkasan['total'] }}</b>Total event</div>
        <div class="kartu"><b>{{ $ringkasan['dibuka'] }}</b>Sedang dibuka</div>
        <div class="kartu"><b>{{ $ringkasan['draft'] }}</b>Draft</div>
        <div class="kartu"><b>{{ $ringkasan['selesai'] }}</b>Selesai</div>
    </div>

    <p><a class="tombol" href="{{ route('events.create') }}">+ Tambah Event</a></p>

    <form class="filter" method="GET" action="{{ route('events.index') }}">
        Cari: <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Nama event">
        Status:
        <select name="status">
            <option value="">Semua</option>
            @foreach (['Draft', 'Dibuka', 'Selesai'] as $s)
                <option value="{{ $s }}" @selected(request('status') == $s)>{{ $s }}</option>
            @endforeach
        </select>
        <button class="tombol" type="submit">Filter</button>
        <a class="tombol tombol-abu" href="{{ route('events.index') }}">Reset</a>
    </form>

    <table>
        <tr>
            <th>No</th><th>Nama Event</th><th>Tanggal</th><th>Lokasi</th><th>Kapasitas</th><th>Status</th><th>Aksi</th>
        </tr>
        @forelse ($events as $event)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $event->nama }}</td>
                <td>{{ $event->tanggal->translatedFormat('j F Y') }}</td>
                <td>{{ $event->lokasi }}</td>
                <td>{{ $event->kapasitas }}</td>
                <td><span class="lencana lencana-{{ strtolower($event->status) }}">{{ $event->status }}</span></td>
                <td>
                    <a href="{{ route('events.show', $event) }}">Detail</a> |
                    <a href="{{ route('events.edit', $event) }}">Edit</a> |
                    <form class="inline" method="POST" action="{{ route('events.destroy', $event) }}"
                          onsubmit="return confirm('Yakin hapus event ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn-hapus" type="submit">Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="7" class="kosong">Tidak ada event yang cocok.</td></tr>
        @endforelse
    </table>

    <p class="jumlah">Menampilkan {{ $events->count() }} dari {{ $ringkasan['total'] }} event</p>
@endsection