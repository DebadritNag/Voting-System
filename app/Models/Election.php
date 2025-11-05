<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Election extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'description', 'start_date', 'end_date', 'status'];
    
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    // Automatically update status based on dates
    protected static function booted()
    {
        static::retrieved(function ($election) {
            $election->updateStatusBasedOnDate();
        });
    }

    /**
     * Update election status based on current date
     * Returns the updated election instance
     */
    public function updateStatusBasedOnDate()
    {
        $now = Carbon::now();
        $newStatus = null;
        
        // Determine the correct status based on dates
        if ($now < $this->start_date) {
            // Election hasn't started yet
            $newStatus = 'Upcoming';
        } elseif ($now >= $this->start_date && $now <= $this->end_date) {
            // Election is currently active
            $newStatus = 'Active';
        } else {
            // Election has ended
            $newStatus = 'Closed';
        }
        
        // Update status only if it has changed
        if ($newStatus && $this->status !== $newStatus) {
            $this->status = $newStatus;
            $this->saveQuietly(); // Save without triggering events
        }
        
        return $this;
    }

    /**
     * Get the display status based on actual date logic
     * Returns: 'Upcoming', 'Active', or 'Closed'
     */
    public function getDisplayStatus()
    {
        $now = Carbon::now();
        
        // If start date is in the future, election is Upcoming
        if ($this->start_date > $now) {
            return 'Upcoming';
        }
        
        // If end date has passed, election is Closed
        if ($this->end_date < $now) {
            return 'Closed';
        }
        
        // Otherwise, election is Active (between start and end dates)
        return 'Active';
    }

    /**
     * Check if election is currently active
     * Returns true only if current time is between start_date and end_date
     */
    public function isActive()
    {
        $now = Carbon::now();
        return $this->start_date <= $now && $now <= $this->end_date;
    }

    /**
     * Check if election has ended
     * Returns true if current time is after end_date
     */
    public function hasEnded()
    {
        return Carbon::now() > $this->end_date;
    }

    /**
     * Check if election is upcoming
     * Returns true if current time is before start_date
     */
    public function isUpcoming()
    {
        return Carbon::now() < $this->start_date;
    }

    /**
     * Check if election is closed
     * Returns true if current time has passed end_date
     */
    public function isClosed()
    {
        return $this->hasEnded();
    }

    // Relationships
    public function candidates()
    {
        return $this->hasMany(Candidate::class);
    }

    public function votes()
    {
        return $this->hasMany(Vote::class);
    }
}
