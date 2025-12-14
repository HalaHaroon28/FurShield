<?php

namespace App\Http\Controllers;

use App\Models\AdoptionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

class UserAdoptionController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $requests = AdoptionRequest::where('shelter_email', $user->email)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.adoptionrequest', compact('requests'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $adoption = AdoptionRequest::findOrFail($id);
        $adoption->status = $request->status;
        $adoption->save();

        $shelterEmail = $adoption->shelter_email;
        $petName = $adoption->pet_name;
        $requestDate = $adoption->created_at->format('F d, Y');
        $status = ucfirst($request->status);

        $messageBody = "Hello,\n\n";
        $messageBody .= "We would like to inform you that the adoption request for the pet '{$petName}', submitted on {$requestDate}, has been [{$status}].\n\n";

        if ($request->status == 'approved') {
            $messageBody .= "Congratulations! You can proceed with the next steps to complete the adoption process.\n";
        } else {
            $messageBody .= "We are sorry to inform you that the request could not be approved at this time. You may contact the shelter for more details or try again later.\n";
        }

        $messageBody .= "\nThank you for using FurShield.\n";
        $messageBody .= "Best regards,\n";
        $messageBody .= "FurShield Team";

        Mail::raw($messageBody, function ($message) use ($shelterEmail, $status) {
            $message->to($shelterEmail)
                ->subject("Adoption Request {$status}");
        });

        return redirect()->back()->with('success', 'Request status updated and email sent!');
    }
}
