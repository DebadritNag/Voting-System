<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'verified',
        'security_option',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'verified' => 'boolean',
        ];
    }

    /**
     * Determine if the user has verified their email address.
     * Only users with 2FA security option need to verify email.
     */
    public function hasVerifiedEmail()
    {
        // If user chose normal registration, consider email as verified
        if ($this->security_option === 'normal') {
            return true;
        }
        
        // If user chose 2FA, check actual verification status
        return ! is_null($this->email_verified_at);
    }

    /**
     * Check if this user requires email verification.
     */
    public function requiresEmailVerification()
    {
        return $this->security_option === '2fa';
    }

    // Relationships
    public function votes()
    {
        return $this->hasMany(Vote::class, 'voter_id');
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function chatLogs()
    {
        return $this->hasMany(ChatLog::class);
    }
}
