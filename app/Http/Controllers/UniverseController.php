<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB; // Importante para que funcione el DB::table

class UniverseController extends Controller
{
    // La función debe estar AQUÍ ADENTRO
    public function index()
    {
        $universes = DB::table('universes')->get();
        return view('universes', compact('universes'));
    }
}