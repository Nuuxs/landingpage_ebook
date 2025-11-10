<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;


class custom1 extends Model
{
    protected $fillable = ['judul_awal', 'judul_highlight', 'judul_akhir', 'highlight_warna', 'katasetelahjudul', 'animasikata1', 'animasikata2', 'animasikata3', 'gambar', 'judulsetelahanimasi'];

protected static function booted()
{
    // Hapus gambar lama saat update (jika gambar diubah)
    static::updating(function ($custom1) {
        // Cek apakah gambar berubah
        if ($custom1->isDirty('gambar')) {
            $oldGambar = $custom1->getOriginal('gambar');
            $oldFilePath = public_path('uploadnew/' . $oldGambar);

            if ($oldGambar && File::exists($oldFilePath)) {
                File::delete($oldFilePath);
            }
        }
    });

    // Hapus gambar saat data dihapus
    static::deleting(function ($custom1) {
        if ($custom1->gambar) {
            $filePath = public_path('uploadnew/' . $custom1->gambar);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }
    });
}

    protected $casts = [
    'animasikata' => 'array',
];
}
