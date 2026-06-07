<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Appeal;
use Carbon\Carbon;


class AppealController extends Controller
{
    public function store(Request $request)
    {
        // Validate input
        $request->validate([
            'description' => 'required|string|max:1000',
        ]);

        // Prevent multiple pending appeals
        $existingAppeal = Appeal::where('user_id', Auth::id())
            ->where('status', 'pending')
            ->first();

        if ($existingAppeal) {
            return back()->with('error', 'You already have a pending appeal.');
        }

        $userId = Auth::id();

    $appeal = Appeal::create([
        'user_id' => $userId,
        'description' => $request->description,
        'status' => 'pending',
        'created_at' => Carbon::now('Asia/Kuala_Lumpur'),
        'updated_at' => Carbon::now('Asia/Kuala_Lumpur'),
    ]);

    return back()->with('success', 'Your appeal has been submitted and is under review.');

    }

    
    public function index()
{
    $appeals = Appeal::with('user')->latest()->paginate(10);
    return view('admin.adminAppeals', compact('appeals'));
}

public function approve(Appeal $appeal)
{
    // Approve appeal and activate user
    $appeal->update(['status' => 'accepted']);
    $appeal->user->update(['status' => 'active']); //sumting wong
    
    
    
    return back()->with('success', 'Appeal approved and user activated successfully.');
}

public function reject(Appeal $appeal)
{
    // Reject appeal
    $appeal->update(['status' => 'denied']);
    
   
    
    return back()->with('success', 'Appeal rejected successfully.');
}
}
