<?php

namespace App\Http\Controllers;

use App\Models\Application;
use App\Models\Job;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicationController extends Controller
{
    public function store(Request $r, $jobId)
    {
        $r->validate([
            'cover_letter' => 'nullable|string',
            'resume' => 'required|mimes:pdf,doc,docx|max:2048', // Resume validation
        ]);

        $job = Job::findOrFail($jobId);

        if (Auth::user()->role !== 'seeker') {
            return response()->json(['message' => 'Only job seekers can apply'], 403);
        }

        // prevent duplicate application
        $exists = Application::where('job_id', $jobId)
            ->where('seeker_id', Auth::id())
            ->exists();
        if ($exists) {
            return response()->json(['message' => 'You already applied.'], 422);
        }

        // store resume
        $resumePath = null;
        if ($r->hasFile('resume')) {
            $resumePath = $r->file('resume')->store('resumes', 'public');
        }

        Application::create([
            'job_id' => $jobId,
            'seeker_id' => Auth::id(),
            'cover_letter' => $r->cover_letter,
            'resume' => $resumePath,
            'status' => 'pending'
        ]);

        return response()->json(['message' => 'Application submitted.']);
    }
}
