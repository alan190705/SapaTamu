<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GuestVisit extends Model
{
    public $timestamps = false;

    protected $fillable = ['invitation_id', 'guest_id', 'ip', 'user_agent', 'visited_at'];

    protected $casts = ['visited_at' => 'datetime'];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }

    public function guest()
    {
        return $this->belongsTo(Guest::class);
    }
}