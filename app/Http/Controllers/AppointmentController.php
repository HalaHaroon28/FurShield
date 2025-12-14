<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Appointment;
use App\Models\Pet;
use App\Models\Vet;

class AppointmentController extends Controller
{
    public function userIndex()
    {
        $pets = Auth::user()->pets;

        $vets = Vet::all();

        $appointments = Auth::user()->appointments()->with(['pet', 'vet'])->get();

        return view('user.appointments', compact('pets', 'vets', 'appointments'));
    }

    public function adminIndex()
    {
        $appointments = Appointment::with(['user', 'pet', 'vet'])->get();

        return view('admin.appointments.index', compact('appointments'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'vet_id' => 'nullable|exists:vets,id',
            'appointment_date_time' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string',
        ]);

        Appointment::create([
            'user_id' => Auth::id(),
            'pet_id' => $validatedData['pet_id'],
            'vet_id' => $validatedData['vet_id'],
            'appointment_date_time' => $validatedData['appointment_date_time'],
            'notes' => $validatedData['notes'],
        ]);

        return redirect()->back()->with('success', 'Appointment booked successfully!');
    }

    // Show edit form
    public function edit(Appointment $appointment)
    {
        // Check if the appointment belongs to logged-in user
        if ($appointment->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $pets = Auth::user()->pets;
        $vets = Vet::all();
        return view('user.appointments_edit', compact('appointment', 'pets', 'vets'));
    }

    // Update appointment
    public function update(Request $request, Appointment $appointment)
    {
        if ($appointment->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $validatedData = $request->validate([
            'pet_id' => 'required|exists:pets,id',
            'vet_id' => 'nullable|exists:vets,id',
            'appointment_date_time' => 'required|date|after_or_equal:today',
            'notes' => 'nullable|string',
        ]);

        $appointment->update($validatedData);

        return redirect()->route('user.index')->with('success', 'Appointment updated successfully!');
    }

    // Delete appointment
    public function destroy(Appointment $appointment)
    {
        if ($appointment->user_id !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $appointment->delete();
        return redirect()->back()->with('success', 'Appointment deleted successfully!');
    }
}
