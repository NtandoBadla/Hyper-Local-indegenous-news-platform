<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReportMedia extends Model
{
    use HasFactory;

    protected $fillable = [
        'report_id',
        'type',
        'url',
        'thumbnail_url',
        'duration',
    ];

    protected $casts = [
        'duration' => 'integer',
    ];

    public function report()
    {
        return $this->belongsTo(Report::class);
    }
}
