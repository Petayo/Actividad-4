<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuperheroController extends Controller {
    public function index() {
        $characters = DB::table('characters')->get(); 
        return view('superheroes', compact('characters'));
    }
}
