<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
            protected $fillable = ['harga', 'fitur','judul','subjudul','show_vat','label_tombol', 'warna_tombol'];

            protected $casts = [
    'fitur' => 'array',
];

}
