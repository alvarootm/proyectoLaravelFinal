<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class AuthController extends Controller
{
    public function form()
    {
        $ultimo = request()->cookie('ultimo');

        return view('login', compact('ultimo'));
    }

    public function login(Request $request)
    {
        $nombre = $request->concesionario;

        $lista = file(storage_path('app/concesionarios.txt')); //confirmo en el txt que sea valido el conce
        $lista = array_map('trim', $lista);

        if (!in_array($nombre, $lista)) {
            return back()->with('error', 'Concesionario no válido');
        }

        session(['concesionario' => $nombre]);

        Cookie::queue('ultimo', date('d/m/Y H:i').' - '.$nombre, 60*24*30);

        return redirect('/coches');
    }
}