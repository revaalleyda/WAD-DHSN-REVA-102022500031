<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['nama' => 'Workshop Laravel untuk Pemula', 'tanggal' => '2026-11-15', 'lokasi' => 'Gedung Tokong Nanas', 'kapasitas' => 100, 'status' => 'Dibuka', 'deskripsi' => 'Workshop pengenalan Laravel untuk mahasiswa yang baru belajar membuat website.'],
            ['nama' => 'Seminar Karier Dunia IT', 'tanggal' => '2026-11-22', 'lokasi' => 'Auditorium Telkom University', 'kapasitas' => 300, 'status' => 'Dibuka', 'deskripsi' => 'Seminar tentang peluang karier di bidang teknologi informasi.'],
            ['nama' => 'Workshop UI/UX Design', 'tanggal' => '2026-11-29', 'lokasi' => 'Gedung Tokong Nanas', 'kapasitas' => 80, 'status' => 'Dibuka', 'deskripsi' => 'Belajar dasar riset pengguna dan membuat desain antarmuka di Figma.'],
            ['nama' => 'Talkshow Startup Digital', 'tanggal' => '2026-12-06', 'lokasi' => 'Aula Gedung Bangkit', 'kapasitas' => 150, 'status' => 'Draft', 'deskripsi' => 'Talkshow bersama founder startup lokal.'],
            ['nama' => 'Workshop Data Analysis', 'tanggal' => '2026-09-10', 'lokasi' => 'Lab Komputer', 'kapasitas' => 50, 'status' => 'Selesai', 'deskripsi' => 'Pengolahan dan visualisasi data untuk pemula.'],
            ['nama' => 'Seminar Keamanan Siber', 'tanggal' => '2026-09-20', 'lokasi' => 'Auditorium Telkom University', 'kapasitas' => 250, 'status' => 'Selesai', 'deskripsi' => 'Mengenal ancaman siber dan cara mencegahnya.'],
        ];

        foreach ($data as $d) {
            Event::create($d);
        }
    }
}
