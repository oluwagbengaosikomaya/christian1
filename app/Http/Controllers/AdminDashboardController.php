<?php

namespace App\Http\Controllers;

use App\Models\Donor;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Post;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalDonors = Donor::count();
        $totalProjects = Project::count();
        $totalPosts = Post::count();
        $totalPayments = Payment::where('status', 'completed')->sum('amount_paid');
        $recentPayments = Payment::with('donor')->latest()->take(10)->get();

        return view('admin.dashboard', compact('totalDonors', 'totalProjects', 'totalPosts', 'totalPayments', 'recentPayments'));
    }

    public function donors()
    {
        $donors = Donor::latest()->paginate(20);
        return view('admin.donors.index', compact('donors'));
    }

    public function toggleDonorStatus($id)
    {
        $donor = Donor::findOrFail($id);
        $donor->status = $donor->status === 'Active' ? 'Inactive' : 'Active';
        $donor->save();

        return back()->with('success', 'Donor status updated successfully!');
    }

    public function deleteDonor($id)
    {
        $donor = Donor::findOrFail($id);
        $donor->delete();

        return back()->with('success', 'Donor deleted successfully!');
    }
}
