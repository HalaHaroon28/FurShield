<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Vet;

class AdminVetController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $vets = Vet::when($search, function ($query, $search) {
            return $query->where('name', 'like', "%{$search}%")
                ->orWhere('specialization', 'like', "%{$search}%");
        })->paginate(10);

        return view('admin.vets', compact('vets'));
    }

    public function destroy($id)
    {
        $vet = Vet::findOrFail($id);
        $vet->delete();

        return redirect()->route('admin.vets')->with('success', 'Veterinarian deleted successfully.');
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,accepted,rejected',
        ]);

        $vet = Vet::findOrFail($id);
        $vet->status = $request->status;
        $vet->save();

        return redirect()->route('admin.vets')->with('success', 'Veterinarian status updated successfully.');
    }
}