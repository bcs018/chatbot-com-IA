<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CadastroPendente extends Model
{
    public function plano()
    {
        return $this->belongsTo(Plano::class);
    }
}
