<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvitationSetting extends Model
{
    protected $fillable = [
        'invitation_id', 'primary_color', 'secondary_color',
        'show_gallery', 'show_gift', 'show_rsvp', 'show_wishes', 'show_countdown',
    ];

    protected $casts = [
        'show_gallery' => 'boolean',
        'show_gift' => 'boolean',
        'show_rsvp' => 'boolean',
        'show_wishes' => 'boolean',
        'show_countdown' => 'boolean',
    ];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }
}