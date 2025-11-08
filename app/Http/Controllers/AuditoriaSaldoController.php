<?php

namespace App\Http\Controllers;

use App\Models\AuditoriaSaldo;

class AuditoriaSaldoController extends Controller
{
    public function index()
    {
        $auditorias = AuditoriaSaldo::with('cuenta')->get();
        return view('auditorias.index', compact('auditorias'));
    }
}
