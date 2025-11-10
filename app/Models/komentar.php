<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;



class komentar extends Model
{
    protected $fillable = ['nama', 'pekerjaan', 'komentar', 'rating', 'gambar'];

protected static function booted()
{
    // Hapus gambar lama saat update (jika gambar diubah)
    static::updating(function ($komentar) {
        // Cek apakah gambar berubah
        if ($komentar->isDirty('gambar')) {
            $oldGambar = $komentar->getOriginal('gambar');
            $oldFilePath = public_path('uploadnew/' . $oldGambar);

            if ($oldGambar && File::exists($oldFilePath)) {
                File::delete($oldFilePath);
            }
        }
    });

    // Hapus gambar saat data dihapus
    static::deleting(function ($komentar) {
        if ($komentar->gambar) {
            $filePath = public_path('uploadnew/' . $komentar->gambar);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }
    });
}

}
