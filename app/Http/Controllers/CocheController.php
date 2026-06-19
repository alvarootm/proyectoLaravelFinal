<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Coche;

class CocheController extends Controller
{
    public function index(Request $request)
    {
        $filtro = $request->filtro ?? 'todos';
        $concesionario = session('concesionario');

        if ($filtro == 'mios') {
            $coches = Coche::where('concesionario', $concesionario)->get();
        } else {
            $coches = Coche::all();
        }

        return view('coches.index', compact('coches', 'concesionario', 'filtro'));
    }

    public function create()
    {
        $concesionarios = file(
            storage_path('app/concesionarios.txt'),
            FILE_IGNORE_NEW_LINES
        );

        return view('coches.create', compact('concesionarios'));
    }

    public function store(Request $request)
    {
        $coche = Coche::where('modelo', $request->modelo)
            ->where('concesionario', $request->concesionario)
            ->first();

        if ($coche) {
            $coche->unidades += $request->unidades;
            $coche->save();
        } else {
            Coche::create([
                'modelo' => $request->modelo,
                'unidades' => $request->unidades,
                'concesionario' => $request->concesionario
            ]);
        }

        return redirect()->route('coches.index');
    }

    public function destroy($id)
    {
        Coche::findOrFail($id)->delete();
        return redirect()->route('coches.index');
    }
}