<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Laboratorio extends Model
{
    protected $fillable = [
        'produto_id',
        'periculosidade',
        'temperatura_conservacao',
        'volume_restante'
    ];

    public function medicamento()
    {
        return $this->belongsTo(Medicamento::class, 'produto_id');
    }
}