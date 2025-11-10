<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;


class custom3 extends Model
{
    protected $fillable = ['nama', 'pekerjaan', 'pragraf1', 'pragraf2', 'pragraf3', 'gambar'];



protected static function booted()
{
    // Hapus gambar lama saat update (jika gambar diubah)
    static::updating(function ($custom3) {
        // Cek apakah gambar berubah
        if ($custom3->isDirty('gambar')) {
            $oldGambar = $custom3->getOriginal('gambar');
            $oldFilePath = public_path('uploadnew/' . $oldGambar);

            if ($oldGambar && File::exists($oldFilePath)) {
                File::delete($oldFilePath);
            }
        }
    });

    // Hapus gambar saat data dihapus
    static::deleting(function ($custom3) {
        if ($custom3->gambar) {
            $filePath = public_path('uploadnew/' . $custom3->gambar);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }
    });
}

}
