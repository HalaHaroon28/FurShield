<?php

namespace App\Http\Controllers;

use App\Models\Pet;
use App\Models\User;
use App\Models\AdoptionRequest;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    private $adminEmail = 'fursheild@admin.com';
    private $adminPassword = 'admin123';

    public function dashboard()
    {
        $user = Auth::user();
        $pets = $user->pets;
        return view('user.dashboard', compact('user', 'pets'));
    }

    public function profile()
    {
        $user = Auth::user();
        return view('user.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'phone_number' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
        ];

        if ($request->hasFile('profile_picture')) {
            if ($user->profile_picture !== 'profile_pics/default.jpg') {
                $oldFilePath = public_path($user->profile_picture);
                if (File::exists($oldFilePath)) {
                    File::delete($oldFilePath);
                }
            }

            $file = $request->file('profile_picture');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();

            $file->move(public_path('profile_pics'), $fileName);

            $userData['profile_picture'] = 'profile_pics/' . $fileName;
        }

        $user->update($userData);

        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    public function orders()
    {
        $user = Auth::user();
        $orders = $user->orders()->latest()->get();
        return view('user.orders', compact('user', 'orders'));
    }

    public function appointments()
    {
        $user = Auth::user();
        $appointments = $user->appointments()->latest()->get();
        return view('user.appointments', compact('user', 'appointments'));
    }


    public function showRegister()
    {
        return view('user.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:user,veterinarian,animal_shelter',
            'profile_picture' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $profilePicturePath = 'profile_pics/default.jpg';

        if ($request->hasFile('profile_picture')) {
            $file = $request->file('profile_picture');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('profile_pics'), $fileName);
            $profilePicturePath = 'profile_pics/' . $fileName;
        }

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
            'profile_picture' => $profilePicturePath,
        ]);

        return redirect()->route('login')->with('success', 'Registration successful! Please login.');
    }

    public function showLogin()
    {
        return view('user.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $email = $request->email;
        $password = $request->password;

        if ($email === $this->adminEmail && $password === $this->adminPassword) {
            session(['admin_logged_in' => true]);
            return redirect('/admin/dashboard');
        }

        if (Auth::attempt(['email' => $email, 'password' => $password])) {
            $request->session()->regenerate();
            $user = Auth::user();

            session(['user_logged_in' => true]);
            session(['user_id' => $user->id]);
            session(['user_name' => $user->name]);

            if ($user->role === 'veterinarian') {
                return redirect('veterinarian/');
            } elseif ($user->role === 'animal_shelter') {
                return redirect('shelters/');
            } else {
                return redirect('/user/dashboard');
            }
        }

        return back()->withErrors([
            'email' => 'Invalid credentials.',
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect()->route('user.index');
    }

    public function storeAppointment(Request $request)
    {
        $request->validate([
            'pet_name' => 'required|string|max:255',
            'pet_type' => 'required|string|max:255',
            'appointment_date' => 'required|date',
            'appointment_time' => 'required',
            'reason' => 'required|string',
        ]);

        $user = Auth::user();

        $appointment = $user->appointments()->create([
            'pet_name' => $request->pet_name,
            'pet_type' => $request->pet_type,
            'appointment_date' => $request->appointment_date,
            'appointment_time' => $request->appointment_time,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return redirect()->back()->with('success', 'Appointment booked successfully!');
    }

    public function adoptionRequests()
    {
        $user = Auth::user();

        $requests = AdoptionRequest::with('pet')
            ->where('pet_owner_id', $user->id)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('user.adoptionrequest', compact('requests'));
    }
}
