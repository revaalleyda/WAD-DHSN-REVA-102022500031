@if ($errors->any())
    <div class="pesan pesan-error">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

<label>Nama Event</label>
<input type="text" name="nama" value="{{ old('nama', $event?->nama) }}" placeholder="Contoh: Workshop Laravel" required>

<label>Tanggal</label>
<input type="date" name="tanggal" value="{{ old('tanggal', $event?->tanggal?->format('Y-m-d')) }}" required>

<label>Lokasi</label>
<input type="text" name="lokasi" value="{{ old('lokasi', $event?->lokasi) }}" placeholder="Contoh: Gedung Tokong Nanas" required>

<label>Kapasitas (orang)</label>
<input type="number" name="kapasitas" min="1" value="{{ old('kapasitas', $event?->kapasitas) }}" placeholder="Contoh: 100" required>

<label>Status</label>
<select name="status">
    @foreach (['Draft', 'Dibuka', 'Selesai'] as $s)
        <option value="{{ $s }}" @selected(old('status', $event?->status ?? 'Draft') == $s)>{{ $s }}</option>
    @endforeach
</select>

<label>Deskripsi</label>
<textarea name="deskripsi" rows="4" placeholder="Penjelasan singkat tentang event">{{ old('deskripsi', $event?->deskripsi) }}</textarea>
