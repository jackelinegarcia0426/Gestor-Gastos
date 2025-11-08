<?php

namespace App\Http\Controllers;

use App\Models\Transaccion;
use App\Models\Cuenta;
use App\Models\Categoria;
use App\Models\AuditoriaSaldo;
use Illuminate\Http\Request;

class TransaccionController extends Controller
{
    public function index()
    {
        $transacciones = Transaccion::with(['cuenta', 'categoria'])->get();
        return view('transacciones.index', compact('transacciones'));
    }

    public function create()
    {
        $cuentas = Cuenta::all();
        $categorias = Categoria::all();
        return view('transacciones.create', compact('cuentas', 'categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'cuenta_id' => 'required',
            'categoria_id' => 'required',
            'tipo' => 'required',
            'monto' => 'required|numeric',
            'fecha' => 'required|date',
            'descripcion' => 'nullable',
        ]);

        $transaccion = Transaccion::create($request->all());

        // Actualizar saldo de la cuenta
        $cuenta = Cuenta::find($request->cuenta_id);
        $saldoAnterior = $cuenta->saldo;

        if ($request->tipo === 'ingreso') {
            $cuenta->saldo += $request->monto;
        } else {
            $cuenta->saldo -= $request->monto;
        }
        $cuenta->save();

        // Registrar auditoría
        AuditoriaSaldo::create([
            'cuenta_id' => $cuenta->id,
            'tipo_cambio' => $request->tipo,
            'monto' => $request->monto,
            'saldo_anterior' => $saldoAnterior,
            'saldo_nuevo' => $cuenta->saldo,
            'nota' => 'Actualización automática por transacción.',
        ]);

        return redirect()->route('transacciones.index')->with('success', 'Transacción registrada correctamente.');
    }
}
