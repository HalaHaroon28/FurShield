<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use Illuminate\Http\Request;

class AdoptPetsController extends Controller
{
    public function index()
    {
        $pets = Pet::all();

        return view('user.pets', compact('pets'));
    }

    public function show(Pet $pet)
    {
        return view('user.pet_details', compact('pet'));
    }
}