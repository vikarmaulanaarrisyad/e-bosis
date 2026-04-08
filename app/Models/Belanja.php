<?php

namespace App\Models;

class Belanja extends Model
{
    public function pendapatan()
    {
        return $this->belongsTo(Pendapatan::class);
    }

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }
}
