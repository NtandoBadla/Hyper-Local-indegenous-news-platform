<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'ward_id',
        'reputation_score',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'reputation_score' => 'integer',
    ];

    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    public function ward()
    {
        return $this->belongsTo(Ward::class);
    }

    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    public function confirmations()
    {
        return $this->hasMany(Confirmation::class);
    }

    public function disputes()
    {
        return $this->hasMany(Dispute::class);
    }

    public function isEditor()
    {
        return $this->role === 'editor';
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }
}
