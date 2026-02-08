<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SuperpowerController extends Controller {
    public function index() {
        $superpowers = DB::table('superpowers')->get(); 
        return view('superpowers', compact('superpowers'));
    }
}