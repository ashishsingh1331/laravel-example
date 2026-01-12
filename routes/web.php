<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Arr;
use App\Models\Job;
use App\Http\Controllers\JobController;




Route::get('/', function () {
    return view('home', [
        'welcomeMessage' => 'Welcome to Our Job Portal',
    ]);
});


// Route::get('/jobs/create', function() {
//     return view('jobs.create');
// });


// Route::post('/jobs', function() {
//   // validate the request
//     request()->validate([
//         'title' => 'required|string|max:255',
//         'location' => 'required|string|max:255',
//         'type' => 'required|string',
//         'employer_id' => '1',
//     ]);

//     $job = Job::create([
//         'title' => request('title'),
//         'location' => request('location'),
//         'type' => request('type'),
//         'employer_id' => 1,
//     ]);


//     return redirect('/jobs/');
// });

// // Wild cards route should be at the bottom
// Route::get('/jobs/{job}', function (Job $job) {

//     //  $job = Job::find((int) $id);
//     return view('jobs.job', [
//         'job' => $job,
//     ]);

// });
// Wild cards route should be at the bottom

// Route::get('/jobs/{job}/edit', function (Job $job) {

//   return view('jobs.edit', [
//       'job' => $job,
//   ]);
// });

// // Update
// Route::patch('/jobs/{id}', function ($id) {
//   //validate the request
//   request()->validate([
//         'title' => 'required|string|max:255',
//         'location' => 'required|string|max:255',
//         'type' => 'required|string',
//         'employer_id' => '1',
//     ]);

//     // Authorize

//     $job = Job::findOrFail((int) $id);
//     $job->update([
//         'title' => request('title'),
//         'location' => request('location'),
//         'type' => request('type'),
//         'employer_id' => 1,
//     ]);

//     return redirect('/jobs/'. $id);
// });

// // Delete
// Route::delete('/jobs/{job}', function (Job $job) {
//   // Authorize

//     $job->delete();

//     return redirect('/jobs');

// });

// // Route::get('/jobs',[JobController::class, 'index']);
// Route::controller(JobController::class)->group(function () {
//     // Route::get('/jobs', 'index');
//     Route::get('/jobs/{job}', 'show');
// });
Route::resource('jobs', JobController::class);
