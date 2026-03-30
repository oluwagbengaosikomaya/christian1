<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DonorDashboardController extends Controller
{
    public function profile()
    {
        $donor = Auth::guard('donor')->user();
        $payments = Payment::where('donor_id', $donor->id)->latest()->paginate(10);
        
        return view('donor.profile', compact('donor', 'payments'));
    }

    public function updateProfile(Request $request)
    {
        $donor = Auth::guard('donor')->user();

        $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name' => 'required|string|max:100',
            'phone_number' => 'required|string|max:100',
            'address' => 'nullable|string|max:255',
        ]);

        $donor->update($request->only(['first_name', 'last_name', 'phone_number', 'address']));

        return back()->with('success', 'Profile updated successfully!');
    }

    public function donate()
    {
        return view('donor.donate');
    }
}
