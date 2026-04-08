<?php

namespace App\Models;

class BelanjaDetail extends Model
{
    public function jenisBelanja()
    {
        return $this->belongsTo(JenisBelanja::class);
    }

    public function belanja()
    {
        return $this->belongsTo(Belanja::class, 'id');
    }

    public function pendapatan()
    {
        return $this->belongsTo(Pendapatan::class);
    }

    public function bulans()
    {
        return $this->hasMany(BelanjaDetailBulan::class)->orderBy('bulan');
    }
}
