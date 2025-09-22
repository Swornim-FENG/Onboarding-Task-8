<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Feedback;
use Illuminate\Support\Facades\Auth;


class FeedbackController extends Controller
{
    public function create()
    {
        return view('feedback.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'message' => 'required|max:500',
        ]);

        Feedback::create([
            'user_id' => Auth::id(), 
            'message' => $request->message,
            'page' => $request->page,
        ]);

        return redirect()->back()->with('success', 'Thank you for your feedback!');
    }
}
