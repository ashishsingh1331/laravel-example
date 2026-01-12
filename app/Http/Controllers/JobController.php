<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Job;

class JobController extends Controller
{
    //

    public function index()
    {
        $jobs = Job::with(['employer', 'tags'])->latest()->cursorPaginate(3);

    return view('jobs.index', [
        'jobs' => $jobs,
    ]);
    }

    public function show(Job $job)
    {
        return view('jobs.show', [
            'job' => $job,
        ]);
    }

    public function edit(Job $job)
    {
       return view('jobs.edit', [
           'job' => $job,
       ]);
    }

    public function store(){

    }

    function update(Job $job){
 request()->validate([
          'title' => 'required|string|max:255',
          'location' => 'required|string|max:255',
          'type' => 'required|string',
          'employer_id' => '1',
        ]);

    $job->update([
        'title' => request('title'),
        'location' => request('location'),
        'type' => request('type'),
        'employer_id' => 1,
    ]);

    return redirect('/jobs/'. $job);
    }
}
