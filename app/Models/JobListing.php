<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JobListing extends Model
{
    use HasFactory;

    protected $fillable = [
        'recruiter_id',
        'title',
        'company_name',
        'location',
        'type',
        'salary_min',
        'salary_max',
        'description',
        'responsibilities',
        'status',
        'applicants_count',
    ];

    public function recruiter()
    {
        return $this->belongsTo(Recruiter::class);
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'job_skill', 'job_listing_id', 'skill_id');
    }

    public function applications()
    {
        return $this->hasMany(Application::class, 'job_listing_id');
    }

    public function getSalaryRangeAttribute(): string
    {
        if ($this->salary_min && $this->salary_max) {
            return '$' . $this->salary_min . 'k - $' . $this->salary_max . 'k';
        }
        return 'Negotiable';
    }
}