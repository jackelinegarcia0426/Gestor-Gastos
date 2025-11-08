<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AuditoriaSaldo extends Model
{
    use HasFactory;

    protected $table = 'auditoria_saldo';

    protected $fillable = [
        'cuenta_id',
        'tipo_cambio',
        'monto',
        'saldo_anterior',
        'saldo_nuevo',
        'nota',
    ];

    public function cuenta()
    {
        return $this->belongsTo(Cuenta::class, 'cuenta_id');
    }
}
