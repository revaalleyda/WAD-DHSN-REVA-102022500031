<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Http\Request;

class EventController extends Controller
{
    // aturan validasi dipakai bersama oleh store dan update
    private function rules(): array
    {
        return [
            'nama'      => 'required|string|max:150',
            'tanggal'   => 'required|date',
            'lokasi'    => 'required|string|max:150',
            'kapasitas' => 'required|integer|min:1',
            'status'    => 'required|in:Draft,Dibuka,Selesai',
            'deskripsi' => 'nullable|string',
        ];
    }

    // READ: daftar event + cari + filter status
    public function index(Request $request)
    {
        $events = Event::query()
            ->when($request->cari, fn ($q, $cari) => $q->where('nama', 'like', "%{$cari}%"))
            ->when($request->status, fn ($q, $status) => $q->where('status', $status))
            ->orderByDesc('tanggal')
            ->get();

        $ringkasan = [
            'total'   => Event::count(),
            'dibuka'  => Event::where('status', 'Dibuka')->count(),
            'draft'   => Event::where('status', 'Draft')->count(),
            'selesai' => Event::where('status', 'Selesai')->count(),
        ];

        return view('events.index', compact('events', 'ringkasan'));
    }

    // CREATE: tampilkan form
    public function create()
    {
        return view('events.create');
    }

    // CREATE: simpan data
    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        Event::create($data);

        return redirect()->route('events.index')
            ->with('success', 'Event berhasil ditambahkan.');
    }

    // READ: detail satu event
    public function show(Event $event)
    {
        return view('events.show', compact('event'));
    }

    // UPDATE: tampilkan form edit
    public function edit(Event $event)
    {
        return view('events.edit', compact('event'));
    }

    // UPDATE: simpan perubahan
    public function update(Request $request, Event $event)
    {
        $data = $request->validate($this->rules());

        $event->update($data);

        return redirect()->route('events.show', $event)
            ->with('success', 'Perubahan berhasil disimpan.');
    }

    // DELETE: hapus event
    public function destroy(Event $event)
    {
        $event->delete();

        return redirect()->route('events.index')
            ->with('success', 'Event berhasil dihapus.');
    }
}
