<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\HantuBanyuLaporan;

class HantuBanyuPelapor extends Model
{
  use SoftDeletes;

  protected $table = 'hantu_banyu_pelapor';

  protected $fillable = [
    'nama_lengkap',
    'alamat',
    'nomor_telepon',
  ];

  public function laporan(): HasOne
  {
    return $this->hasOne(HantuBanyuLaporan::class, 'pelapor_id');
  }
}
