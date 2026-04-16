<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Sponsor;
use App\Models\Post;
use App\Models\Donation;

class PublicController extends Controller
{
    public function index()
    {
        $sponsors = Sponsor::all();
        $posts = Post::where('status', true)->latest()->get();
        return view('home', compact('sponsors', 'posts'));
    }

    public function storeDonation(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'batch' => 'required|string|max:10',
            'amount' => 'required|numeric|min:1',
            'payment_method' => 'required|string',
            'given_to' => 'required|string|max:255',
            'remark' => 'nullable|string',
        ]);

        Donation::create($validated);

        return back()->with('success', 'আপনার ডোনেশন সফলভাবে গৃহীত হয়েছে। ধন্যবাদ!');
    }
}
