<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'venue', 'event_date', 'fee', 'capacity', 'status'
    ];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}