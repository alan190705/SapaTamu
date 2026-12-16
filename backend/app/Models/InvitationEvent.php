<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvitationEvent extends Model
{
    protected $fillable = [
        'invitation_id', 'name', 'event_at', 'location_name',
        'address', 'latitude', 'longitude', 'maps_url',
    ];

    protected $casts = [
        'event_at' => 'datetime',
        'latitude' => 'float',
        'longitude' => 'float',
    ];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }
}