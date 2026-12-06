<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Program extends Model
{
    protected $fillable = [
        'nama_program',
        'deskripsi',
        'kategori',
        'jenjang',
        'durasi',
        'gambar',
    ];

    public function imageUrl(): string
    {
        if (Str::startsWith($this->gambar, 'program/')) {
            return asset($this->gambar);
        }

        return Storage::disk('public')->url($this->gambar);
    }
}
