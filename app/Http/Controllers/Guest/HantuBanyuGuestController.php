<?php

namespace App\Http\Controllers\Guest;

use App\Http\Controllers\Controller;
use App\Support\HantuBanyu\OtorisasiPengelola;
use App\Support\HantuBanyu\StatistikLaporan;

/**
 * Statistik laporan Hantu Banyu untuk halaman publik, mencakup seluruh kota.
 */
class HantuBanyuGuestController extends Controller
{
  public string $page_context = 'Hantu Banyu';

  public function index()
  {
    return view('guest.pages.hantu-banyu.index', array_merge(
      StatistikLaporan::compute(),
      [
        'meta_description' => 'Laporkan masalah banjir dan kerusakan saluran drainase dan irigasi melalui layanan Hantu Banyu Dinas PUPR Kota Samarinda.',
        'page_title' => 'Hantu Banyu',
        'page_subtitle' => 'Layanan Umum',
        'page_context' => $this->page_context,

        // Menentukan munculnya tombol "Buat Pengaduan".
        'boleh_kelola' => (new OtorisasiPengelola())->bolehKelola(),
      ]
    ));
  }
}
