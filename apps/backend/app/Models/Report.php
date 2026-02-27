<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'ward_id',
        'original_language',
        'title',
        'body',
        'status',
        'ai_tags',
        'neutrality_score',
    ];

    protected $casts = [
        'ai_tags' => 'array',
        'neutrality_score' => 'float',
    ];

    protected $with = ['user', 'ward', 'media'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function ward()
    {
        return $this->belongsTo(Ward::class);
    }

    public function media()
    {
        return $this->hasMany(ReportMedia::class);
    }

    public function confirmations()
    {
        return $this->hasMany(Confirmation::class);
    }

    public function disputes()
    {
        return $this->hasMany(Dispute::class);
    }

    public function getConfirmationsCountAttribute()
    {
        return $this->confirmations()->count();
    }

    public function getDisputesCountAttribute()
    {
        return $this->disputes()->count();
    }
}
