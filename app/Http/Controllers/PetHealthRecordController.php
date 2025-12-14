<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pet;
use App\Models\HealthRecord;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PetHealthRecordController extends Controller
{
    public function show(Pet $pet)
    {
        if (Auth::id() !== $pet->user_id) {
            abort(403);
        }

        $pet->load('healthRecords.images');

        return view('user.pets.show', compact('pet'));
    }

    public function store(Request $request, Pet $pet)
    {
        // Only the pet owner can add records
        if (Auth::id() !== $pet->user_id) {
            return redirect()->back()->with('error', 'Unauthorized access.');
        }

        try {
            $validatedData = $request->validate([
                'vaccination_name'    => 'nullable|string|max:255',
                'vaccination_date'    => 'nullable|date',
                'allergies'           => 'nullable|string',
                'illnesses'           => 'nullable|string',
                'treatment_history'   => 'nullable|string',
                'milestones'          => 'nullable|string',
                'insurance_policy'    => 'nullable|boolean',
                'files'               => 'nullable|array|max:8',
                'files.*'             => 'mimes:jpeg,png,jpg,gif,svg,pdf|max:2048'
            ]);
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        }

        DB::beginTransaction();

        try {
            $record = $pet->healthRecords()->create([
                'user_id'           => Auth::id(),
                'vaccination_name'  => $validatedData['vaccination_name'] ?? null,
                'vaccination_date'  => $validatedData['vaccination_date'] ?? null,
                'allergies'         => $validatedData['allergies'] ?? null,
                'illnesses'         => $validatedData['illnesses'] ?? null,
                'treatment_history' => $validatedData['treatment_history'] ?? null,
                'milestones'        => $validatedData['milestones'] ?? null,
                'insurance_policy'  => $validatedData['insurance_policy'] ?? null,
            ]);

            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $path = $file->store('health_records_images', 'public');
                    $record->images()->create([
                        'image_path' => $path
                    ]);
                }
            }

            DB::commit();

            return redirect()->route('user.pets.show', $pet->id)->with('success', 'Health record added successfully!');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Could not save health record: ' . $e->getMessage());
        }
    }

    public function vetView(\App\Models\Pet $pet)
    {
        $records = $pet->healthRecords()->latest()->get();
        return view('veterinarian.pet-history', compact('pet', 'records'));
    }
    public function edit(Pet $pet, HealthRecord $record)
{
    return view('user.edit-health-record', compact('pet', 'record'));
}

public function update(Request $request, Pet $pet, HealthRecord $record)
{
    $request->validate([
        'vaccination_name' => 'nullable|string|max:255',
        'vaccination_date' => 'nullable|date',
        'allergies' => 'nullable|string',
        'illnesses' => 'nullable|string',
        'treatment_history' => 'nullable|string',
        'milestones' => 'nullable|string',
        'insurance_policy' => 'nullable|boolean',
    ]);

    $record->update($request->all());

    return redirect()->route('user.pets.show', $pet->id)->with('success', 'Health record updated successfully!');
}

public function destroy(Pet $pet, HealthRecord $record)
{
    $record->delete();

    return redirect()->route('user.pets.show', $pet->id)->with('success', 'Health record deleted successfully!');
}

}