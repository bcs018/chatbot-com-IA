<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CadastroPendente extends Model
{
    protected $table = 'cadastros_pendentes';

    public function plano()
    {
        return $this->belongsTo(Plano::class);
    }
}
