<?php

namespace App\Models;

class BelanjaDetailBulan extends Model
{
    public function detail()
    {
        return $this->belongsTo(BelanjaDetail::class, 'belanja_detail_id');
    }
}
