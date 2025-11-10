<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\File;


class gambarcontoh extends Model
{
        protected $fillable = ['gambarcontoh'];


protected static function booted()
{
    // Hapus gambar lama saat update (jika gambar diubah)
    static::updating(function ($gambarcontoh) {
        // Cek apakah gambar berubah
        if ($gambarcontoh->isDirty('gambar')) {
            $oldGambar = $gambarcontoh->getOriginal('gambar');
            $oldFilePath = public_path('uploadnew/' . $oldGambar);

            if ($oldGambar && File::exists($oldFilePath)) {
                File::delete($oldFilePath);
            }
        }
    });

    // Hapus gambar saat data dihapus
    static::deleting(function ($gambarcontoh) {
        if ($gambarcontoh->gambar) {
            $filePath = public_path('uploadnew/' . $gambarcontoh->gambar);
            if (File::exists($filePath)) {
                File::delete($filePath);
            }
        }
    });
}

}
