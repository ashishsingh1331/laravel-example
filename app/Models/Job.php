<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Job extends Model{
    use HasFactory;
    protected $table = 'job_listing';

    // // Fields that are mass assignable
    // protected $fillable = [
    //     'title',
    //     'location',
    //     'type',
    //     'employer_id',
    // ];

    // Disable mass assignment protection
    protected $guarded = [];

    public function employer()
    {
        return $this->belongsTo(Employer::class, 'employer_id');
    }

    public function tags() {
      return $this->belongsToMany(\App\Models\Tag::class, 'job_tag', 'job_listing_id', 'tag_id');
    }
}
