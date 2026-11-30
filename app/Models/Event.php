<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = ['title', 'description', 'event_date', 'user_id', 'venue_id', 'event_category_id'];

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function venue()
    {
        return $this->belongsTo(Venue::class,'venue_id');
    }

    public function eventCategory()
    {
        return $this->belongsTo(EventCategory::class,'event_category_id');
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
}
