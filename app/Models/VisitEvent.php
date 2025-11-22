<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitEvent extends Model
{
    use HasFactory;

    protected $table = 'VisitEvents';
    protected $fillable = [
        'visit_id',
        'user_id',
        'event_type',
        'lat',
        'lng',
        'distance_m',
        'status_from',
        'status_to',
        'summary',
    ];

    public function visit()
    {
        return $this->belongsTo(Visit::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
