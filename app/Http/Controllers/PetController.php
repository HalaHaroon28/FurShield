<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PetController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $pets = $user->pets;

        return view('user.dashboard', compact('pets', 'user'));
    }

    public function create()
    {
        return view('user.pets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer',
            'species' => 'required|string|max:255',
            'breed' => 'required|string|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'nullable|string',
        ]);

        $user = Auth::user();

        // Save image directly to public/uploads
        $image = $request->file('image');
        $imageName = time() . '_' . $image->getClientOriginalName();
        $image->move(public_path('uploads'), $imageName);

        $user->pets()->create([
            'name' => $request->name,
            'age' => $request->age,
            'species' => $request->species,
            'breed' => $request->breed,
            'image' => $imageName, // store only filename
            'description' => $request->description,
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Pet added successfully!');
    }



    public function update(Request $request, Pet $pet)
    {
        if ($pet->user_id !== Auth::id()) {
            return redirect()->route('user.dashboard')->with('error', 'You are not authorized to update this pet.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'age' => 'required|integer',
            'species' => 'required|string|max:255',
            'breed' => 'required|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            $oldImagePath = public_path('uploads/' . $pet->image);
            if ($pet->image && file_exists($oldImagePath)) {
                unlink($oldImagePath);
            }

            $image = $request->file('image');
            $imageName = time() . '_' . $image->getClientOriginalName();
            $image->move(public_path('uploads'), $imageName);

            $pet->image = $imageName;
        }

        $pet->name = $request->name;
        $pet->age = $request->age;
        $pet->species = $request->species;
        $pet->breed = $request->breed;
        $pet->save();

        return redirect()->route('user.dashboard')->with('success', 'Pet updated successfully!');
    }




    public function edit(Pet $pet)
    {
        if ($pet->user_id !== Auth::id()) {
            return redirect()->route('user.dashboard')->with('error', 'You are not authorized to edit this pet.');
        }

        return view('user.pets.edit', compact('pet'));
    }


    public function destroy(Pet $pet)
    {
        if ($pet->user_id !== Auth::id()) {
            return redirect()->route('user.dashboard')->with('error', 'You are not authorized to delete this pet.');
        }

        $imagePath = public_path('uploads/' . $pet->image);
        if ($pet->image && file_exists($imagePath)) {
            unlink($imagePath);
        }

        $pet->delete();

        return redirect()->route('user.dashboard')->with('success', 'Pet deleted successfully!');
    }



    public function show(Pet $pet)
    {
        return view('user.pet-details', compact('pet'));
    }
}
