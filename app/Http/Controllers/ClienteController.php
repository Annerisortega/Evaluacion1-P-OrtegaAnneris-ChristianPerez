<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cliente;

class ClienteController extends Controller
{
    public function create()
    {
        return view('clientes.crear');
    }

    public function store(Request $request)
    {
        Cliente::create($request->all());
        return redirect('/clientes/crear')->with('success', 'Cliente registrado');
    }
}
