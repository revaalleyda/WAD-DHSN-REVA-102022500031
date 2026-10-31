<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    // kolom yang boleh diisi lewat Event::create() dan $event->update()
    protected $fillable = ['nama', 'tanggal', 'lokasi', 'kapasitas', 'status', 'deskripsi'];

    // kolom tanggal otomatis jadi objek tanggal (bisa di-format)
    protected $casts = ['tanggal' => 'date'];
}
