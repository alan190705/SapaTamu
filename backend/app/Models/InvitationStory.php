<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvitationStory extends Model
{
    protected $fillable = [
        'invitation_id', 'title', 'story_date', 'description', 'sort_order',
    ];

    protected $casts = [
        'story_date' => 'date',
    ];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }
}