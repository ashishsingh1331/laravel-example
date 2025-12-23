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
    return view('jobs', [
        'jobs' => Job::all(),
    ]);
});

Route::get('/jobs/{id}', function ($id) {

     $job = Job::find((int) $id);
    return view('job', [
        'job' => $job,
    ]);
});
