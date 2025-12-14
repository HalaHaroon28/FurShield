<?php

namespace App\Http\Controllers;

use App\Models\Vet;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class VetController extends Controller
{
    public function index()
    {
        $vet = Vet::where('email', Auth::user()->email)->first();

        $vets = $vet ? collect([$vet]) : collect();

        return view('veterinarian.vets.index', compact('vets'));
    }


    public function create()
    {
        return view('veterinarian.vets.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:vets,email',
            'contact_no' => 'required',
            'age' => 'nullable|integer',
            'gender' => 'nullable',
            'specialization' => 'nullable',
            'experience' => 'nullable|integer',
            'time_slots' => 'nullable',
        ]);

        Vet::create($request->all());

        return redirect()->route('vets.index')->with('success', 'Vet added successfully');
    }

    public function edit(Vet $vet)
    {
        return view('veterinarian.vets.edit', compact('vet'));
    }

    public function update(Request $request, Vet $vet)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:vets,email,' . $vet->id,
            'contact_no' => 'required',
            'age' => 'nullable|integer',
            'gender' => 'nullable',
            'specialization' => 'nullable',
            'experience' => 'nullable|integer',
            'time_slots' => 'nullable',
        ]);

        $vet->update($request->all());

        return redirect()->route('vets.index')->with('success', 'Vet updated successfully');
    }

    public function destroy(Vet $vet)
    {
        $vet->delete();
        return redirect()->route('vets.index')->with('success', 'Vet deleted successfully');
    }

    public function adminIndex(Request $request)
    {
        $search = $request->input('search');

        $vets = Vet::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                ->orWhere('specialization', 'like', "%{$search}%");
        })->get();

        return view('admin.vets.index', compact('vets'));
    }

    public function showAppointments()
    {
        $vet = Vet::where('email', Auth::user()->email)->first();

        if (!$vet) {
            $appointments = collect(); 
        } else {
            $appointments = Appointment::with(['user', 'pet', 'vet'])
                ->where('vet_id', $vet->id)
                ->latest()
                ->get();
        }

        return view('veterinarian.vets.appointments', compact('appointments'));
    }

    public function updateAppointmentStatus(Request $request, Appointment $appointment)
    {
        $status = $request->input('status');

        $vet = Vet::where('email', Auth::user()->email)->first();
        if ($appointment->vet_id !== $vet->id) {
            abort(403, 'Unauthorized');
        }

        $appointment->status = $status;
        $appointment->save();

        if ($appointment->user && $appointment->user->email) {
            $to_email = $appointment->user->email;
            $subject = "Appointment Status Updated";

            $message = "
            <h3>Hello {$appointment->user->name},</h3>
            <p>Your appointment for pet <strong>{$appointment->pet->name}</strong> with 
            vet <strong>{$vet->name}</strong> has been <strong>" . ucfirst($status) . "</strong>.</p>
            <p>Date & Time: " . \Carbon\Carbon::parse($appointment->appointment_date_time)->format('Y-m-d h:i A') . "</p>
            <p>Thank you!</p>
        ";

            Mail::html($message, function ($mail) use ($to_email, $subject) {
                $mail->to($to_email)
                    ->subject($subject);
            });
        }

        return redirect()->back()->with('success', 'Appointment status updated and Email Has Been Sent to User!');
    }
}
