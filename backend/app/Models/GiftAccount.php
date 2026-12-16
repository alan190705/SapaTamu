<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GiftAccount extends Model
{
    protected $fillable = [
        'invitation_id', 'bank_name', 'account_number', 'account_holder', 'sort_order',
    ];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }
}