<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Candidate extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'nis',
        'class',
        'academic_year',
        'vision',
        'mission',
        'photo'
    ];

    /**
     * Get all votes for this candidate
     */
    public function votes()
    {
        return $this->hasMany(Vote::class);
    }

    /**
     * Get total votes count
     */
    public function votesCount(): int
    {
        return $this->votes()->count();
    }

    /**
     * Get photo URL
     */
    public function getPhotoUrlAttribute(): string
    {
        if ($this->photo) {
            return asset('uploads/candidates/' . $this->photo);
        }
        return asset('images/default-candidate.png');
    }
}