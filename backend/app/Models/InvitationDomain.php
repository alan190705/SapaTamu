<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvitationDomain extends Model
{
    protected $fillable = [
        'invitation_id', 'domain', 'is_primary', 'is_verified', 'verified_at',
    ];

    protected $casts = [
        'is_primary' => 'boolean',
        'is_verified' => 'boolean',
        'verified_at' => 'datetime',
    ];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }
}