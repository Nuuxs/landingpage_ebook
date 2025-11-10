<?php

namespace App\Http\Controllers;

use App\Models\buttoncustom1;
use App\Models\custom1;
use Illuminate\Http\Request;
use App\Models\komentar;
use App\Models\gambarcontoh;
use App\Models\Paket;
use App\Models\custom2;
use App\Models\custommateri;
use App\Models\faqs;
use App\Models\footer;
use App\Models\judulcustom2;
use App\Models\judulcustom3;
use App\Models\judulcustom4;
use App\Models\judulcustom5;
use App\Models\judulcustom6;
use App\Models\judulcustom7;
use App\Models\judulcustom8;

class KomentarController extends Controller
{


public function index()
{
    $komentars = komentar::latest()->get();
    $custom2s = custom2::all();
    $custommateri = custommateri::all();
    $faqs = faqs::all();
    $gambarcontohs = gambarcontoh::latest()->get(); // dari DB kedua
    $pakets = Paket::all();
    $custom1s = custom1::all();
    $judulcustom2s = judulcustom2::all();
    $judulcustom3s = judulcustom3::all();
    $judulcustom4s = judulcustom4::all();
    $judulcustom5s = judulcustom5::all();
    $judulcustom6s = judulcustom6::all();
    $judulcustom7s = judulcustom7::all();
    $judulcustom8s = judulcustom8::all();
    $buttoncustom1s = buttoncustom1::all();
    $footers = footer::all();


    return view('home', compact('komentars', 'gambarcontohs', 'pakets', 'custom1s', 'custom2s','custommateri', 'faqs', 'judulcustom2s', 'judulcustom3s', 'judulcustom4s', 'judulcustom5s', 'judulcustom6s', 'judulcustom7s', 'judulcustom8s', 'buttoncustom1s', 'footers'));
}

}
