<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InvitationGallery extends Model
{
    protected $fillable = ['invitation_id', 'file_path', 'caption', 'sort_order'];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }
}