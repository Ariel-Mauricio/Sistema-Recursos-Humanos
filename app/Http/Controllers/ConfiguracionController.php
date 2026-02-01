<?php

namespace App\Http\Controllers;

use App\Models\ParametroSistema;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ConfiguracionController extends Controller
{
    public function index(): View
    {
        $parametros = ParametroSistema::where('editable', true)
            ->orderBy('modulo')
            ->get();

        return view('configuracion.index', ['parametros' => $parametros]);
    }

    public function actualizarParametros(Request $request)
    {
        foreach ($request->parametros as $clave => $valor) {
            ParametroSistema::where('clave', $clave)->update(['valor' => $valor]);
        }

        return back()->with('success', 'Parámetros actualizados correctamente');
    }

    public function actualizarParametro(Request $request)
    {
        $request->validate([
            'clave' => 'required|string|exists:parametro_sistema,clave',
            'valor' => 'required|string',
        ]);

        ParametroSistema::where('clave', $request->clave)->update(['valor' => $request->valor]);

        return back()->with('success', 'Parámetro actualizado correctamente');
    }
}
