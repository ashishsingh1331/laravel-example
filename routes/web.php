<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Arr;
use App\Models\Job;




Route::get('/', function () {
    return view('home', [
        'welcomeMessage' => 'Welcome to Our Job Portal',
    ]);
});

Route::get('/jobs', function() {
  $jobs = Job::with(['employer', 'tags'])->latest()->cursorPaginate(3);

    return view('jobs.index', [
        'jobs' => $jobs,
    ]);
});

Route::get('/jobs/create', function() {
    return view('jobs.create');
});


Route::post('/jobs', function() {
  // validate the request
    request()->validate([
        'title' => 'required|string|max:255',
        'location' => 'required|string|max:255',
        'type' => 'required|string',
        'employer_id' => '1',
    ]);

    $job = Job::create([
        'title' => request('title'),
        'location' => request('location'),
        'type' => request('type'),
        'employer_id' => 1,
    ]);


    return redirect('/jobs/');
});

// Wild cards route should be at the bottom
Route::get('/jobs/{id}', function ($id) {

     $job = Job::find((int) $id);
    return view('jobs.job', [
        'job' => $job,
    ]);
});
