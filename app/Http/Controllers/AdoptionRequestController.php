<?php

namespace App\Http\Controllers;

use App\Models\AdoptionRequest;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdoptionRequestController extends Controller
{
    public function index()
    {
        $shelter = Auth::user();
        $requests = AdoptionRequest::where('shelter_id', $shelter->id)->get();

        return view('shelters.adoptions.index', compact('requests'));
    }

    public function create($petId)
    {
        $pet = Pet::findOrFail($petId);
        $shelter = Auth::user();

        return view('shelters.adoptions.create', compact('pet', 'shelter'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'message' => 'nullable|string|max:500',
        ]);

        $pet = Pet::findOrFail($request->pet_id);
        $shelter = Auth::user();

        AdoptionRequest::create([
            'pet_id'        => $pet->id,
            'pet_owner_id'  => $pet->user_id,
            'pet_name'      => $pet->name,
            'shelter_id'    => $shelter->id,
            'shelter_email' => $shelter->email,
            'reason'        => $request->reason,
            'status'        => 'pending',
        ]);

        return redirect()->route('adoptions.index')->with('success', 'Adoption request submitted!');
    }

    public function destroy(AdoptionRequest $adoption)
    {
        // Optional: Check if the authenticated user owns the shelter
        if ($adoption->shelter_id !== Auth::id()) {
            return redirect()->route('adoptions.index')->with('error', 'You are not authorized to delete this request.');
        }

        $adoption->delete();

        return redirect()->route('adoptions.index')->with('success', 'Adoption request deleted successfully!');
    }
}
