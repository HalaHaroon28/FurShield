<?php
namespace App\Http\Controllers;

use App\Models\Shelterpet;

class ShelterPetController extends Controller
{
    public function index()
    {
       
        $pets = Shelterpet::all();
        return view('shelters.adoptablepets.index', compact('pets'));
    }
}
