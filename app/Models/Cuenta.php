<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cuenta extends Model
{
    use HasFactory;

    protected $table = 'cuentas';

    protected $fillable = [
        'nombre',
        'descripcion',
        'saldo',
        'moneda',
    ];

    public function transacciones()
    {
        return $this->hasMany(Transaccion::class, 'cuenta_id');
    }

    public function auditorias()
    {
        return $this->hasMany(AuditoriaSaldo::class, 'cuenta_id');
    }
}
