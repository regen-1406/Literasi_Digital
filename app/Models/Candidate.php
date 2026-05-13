<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'headline',
        'location',
        'phone',
        'avatar',
        'resume',
        'bio',
        'github',
        'linkedin',
        'portfolio',
        'availability',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function skills()
    {
        return $this->belongsToMany(Skill::class, 'candidate_skill');
    }

    public function applications()
    {
        return $this->hasMany(Application::class);
    }
}