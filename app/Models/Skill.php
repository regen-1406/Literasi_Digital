<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
    ];

    public function candidates()
    {
        return $this->belongsToMany(Candidate::class, 'candidate_skill');
    }

    public function jobListings()
    {
        return $this->belongsToMany(JobListing::class, 'job_skill', 'skill_id', 'job_listing_id');
    }
}