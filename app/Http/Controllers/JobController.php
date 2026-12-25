<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Mail;
use App\Mail\JobPosted;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Job;

use Illuminate\Support\Facades\Gate;


class JobController extends Controller
{
    //
    public  function index()
    {
        $job = Job::with('employer')->latest()->simplePaginate(10);
        return view('jobs.index', [
            "jobs" => $job
        ]);
    }
    public  function create()
    {
        return view('jobs.create');
    }
    public  function show(Job $job)
    {
        return view('jobs.show', ['job' => $job]);
    }
    public  function store()
    {
        request()->validate([
            'title' => ['required', 'min:3'],
            'salary' => ['required']
        ]);
        $job = Job::create([
            'title' => request('title'),
            'salary' => request('salary'),
            'employer_id' => 1
        ]);
        Mail::to($job->employer->user)->send(
            new JobPosted($job)
        );
        return redirect('/jobs');
    }
    public  function edit(Job $job)
    {

        // Gate::Authorize('edit_job', $job);
        // if ($job->employer->user->isNot(Auth::user())) {
        //     abort(403);
        // }
        return view('jobs.edit', ['job' => $job]);
    }
    public  function update(Job $job)
    {
        //validation 
        request()->validate([
            'title' => ['required', 'min:3'],
            'salary' => ['required']
        ]);

        //authoriz(on hold ..)
        //update 
        $job->update([
            'title' => request('title'),
            'salary' => request('salary')
        ]);

        //redirect to ...
        return redirect('/jobs/' . $job->id);
    }
    public  function destroy(Job $job)
    {
        $job->delete();
        return redirect('/jobs');
    }
}
