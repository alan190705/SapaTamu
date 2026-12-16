<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    protected $fillable = [
        'invitation_id', 'name', 'phone', 'email', 'token', 'max_people', 'notes',
    ];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }

    public function visits()
    {
        return $this->hasMany(GuestVisit::class);
    }
}