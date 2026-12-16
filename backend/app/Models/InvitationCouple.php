<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvitationCouple extends Model
{
    protected $fillable = [
        'invitation_id',
        'groom_name', 'groom_nickname', 'groom_photo', 'groom_parents', 'groom_bio',
        'bride_name', 'bride_nickname', 'bride_photo', 'bride_parents', 'bride_bio',
    ];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }
}