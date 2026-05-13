<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    use HasFactory;

    protected $fillable = [
        'candidate_id',
        'job_listing_id',
        'status',
        'match_score',
        'cover_letter',
        'applied_at',
    ];

    protected function casts(): array
    {
        return [
            'applied_at' => 'datetime',
        ];
    }

    public function candidate()
    {
        return $this->belongsTo(Candidate::class);
    }

    public function jobListing()
    {
        return $this->belongsTo(JobListing::class, 'job_listing_id');
    }

    public function interview()
    {
        return $this->hasOne(Interview::class);
    }

    public function getMatchScoreColorAttribute(): string
    {
        if ($this->match_score >= 80) return 'green';
        if ($this->match_score >= 50) return 'yellow';
        return 'red';
    }
}