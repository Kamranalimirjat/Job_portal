<?php

namespace App\Http\Controllers;

use App\Models\Job;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class JobController extends Controller
{
    public function index(Request $request)
    {
        $query = Job::with('employer', 'category');

        if ($request->filled('q')) {
            $query->where(function($q) use ($request) {
                $q->where('title','like','%'.$request->q.'%')
                  ->orWhere('description','like','%'.$request->q.'%');
            });
        }
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }
        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }
        if ($request->filled('salary_min')) {
            $query->where('salary_min', '>=', $request->salary_min);
        }

        $jobs = $query->latest()->paginate(10);
        $categories = Category::all();

        if ($request->ajax()) {
            return view('jobs.partials.list', compact('jobs'))->render();
        }

        return view('jobs.index', compact('jobs', 'categories'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('jobs.create', compact('categories'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'title' => 'required|string',
            'description' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'location' => 'nullable|string',
            'salary_min' => 'nullable|integer',
            'salary_max' => 'nullable|integer'
        ]);

        $slug = Str::slug($r->title);
        $count = Job::where('slug', 'like', $slug . '%')->count();
        if ($count) {
            $slug .= '-' . ($count + 1);
        }

        $job = Job::create([
            'employer_id' => Auth::id(),
            'title' => $r->title,
            'slug' => $slug,
            'description' => $r->description,
            'category_id' => $r->category_id,
            'location' => $r->location,
            'salary_min' => $r->salary_min,
            'salary_max' => $r->salary_max,
        ]);

        return redirect()->route('jobs.show', $job->id)->with('success', 'Job posted.');
    }

    public function show($id)
    {
        $job = Job::with('employer', 'category', 'applications')->findOrFail($id);
        return view('jobs.show', compact('job'));
    }

    public function edit($id)
    {
        $job = Job::findOrFail($id);
        if (Auth::id() != $job->employer_id) {
            abort(403);
        }
        $categories = Category::all();
        return view('jobs.edit', compact('job', 'categories'));
    }

    public function update(Request $r, $id)
    {
        $job = Job::findOrFail($id);
        if (Auth::id() != $job->employer_id) {
            abort(403);
        }

        $r->validate([
            'title' => 'required|string',
            'description' => 'required|string',
        ]);

        $job->update($r->only(['title', 'description', 'category_id', 'location', 'salary_min', 'salary_max']));
        return redirect()->route('jobs.show', $job->id)->with('success', 'Job updated.');
    }

    public function destroy($id)
    {
        $job = Job::findOrFail($id);
        if (Auth::id() != $job->employer_id) {
            abort(403);
        }
        $job->delete();
        return redirect()->route('home')->with('success', 'Job deleted.');
    }
}
