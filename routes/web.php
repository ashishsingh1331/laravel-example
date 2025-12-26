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
  $jobs = Job::with(['employer', 'tags'])->cursorPaginate(3);

    return view('jobs', [
        'jobs' => $jobs,
    ]);
});

Route::get('/jobs/{id}', function ($id) {

     $job = Job::find((int) $id);
    return view('job', [
        'job' => $job,
    ]);
});
