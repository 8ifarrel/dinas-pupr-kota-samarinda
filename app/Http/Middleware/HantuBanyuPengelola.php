<?php

namespace App\Http\Middleware;

use App\Support\HantuBanyu\OtorisasiPengelola;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Jaga aksi yang MENGUBAH data Hantu Banyu: membuat laporan dan memperbarui
 * tindak lanjutnya.
 *
 * Melihat isi Hantu Banyu terbuka untuk publik. Yang dijaga di sini hanya
 * hak mengubahnya, yang dipegang unit pemilik layanan (plus super admin).
 *
 * Penjagaan ini melengkapi, bukan menggantikan, penyembunyian tombol di
 * tampilan: tombol yang hilang tidak menghalangi permintaan yang dikirim
 * langsung ke rutenya.
 */
class HantuBanyuPengelola
{
  public function handle(Request $request, Closure $next)
  {
    // Pengunjung yang belum login diarahkan ke login E-Panel, bukan ditolak
    // mentah-mentah: bisa jadi ia memang admin yang belum masuk.
    if (!Auth::guard('web')->check()) {
      return redirect()->guest(route('admin.login.index'));
    }

    $otorisasi = new OtorisasiPengelola();

    if (!$otorisasi->bolehKelola()) {
      abort(403, 'Hanya ' . $otorisasi->namaUnitPemilik()
        . ' yang dapat mengelola laporan Hantu Banyu. Akun Anda tetap dapat melihat seluruh datanya.');
    }

    return $next($request);
  }
}
