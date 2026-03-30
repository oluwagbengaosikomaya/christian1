<?php

namespace App\Http\Controllers;

use App\Models\Newsletter;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:newsletters,email',
        ]);

        Newsletter::create($request->all());

        return back()->with('success', 'Successfully subscribed to newsletter!');
    }

    public function index()
    {
        $newsletters = Newsletter::latest()->paginate(20);
        return view('admin.newsletters.index', compact('newsletters'));
    }
}
