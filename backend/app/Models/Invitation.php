<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Invitation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'user_id', 'template_id', 'slug', 'title', 'status',
        'published_at', 'view_count',
    ];

    protected $casts = [
        'published_at' => 'datetime',
        'view_count' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }
    
        public function template()
    {
        return $this->belongsTo(Template::class);
    }

        public function couple()
    {
        return $this->hasOne(InvitationCouple::class);
    }

        public function events()
    {
        return $this->hasMany(InvitationEvent::class);
    }

        public function stories()
    {
        return $this->hasMany(InvitationStory::class);
    }

        public function galleries()
    {
        return $this->hasMany(InvitationGallery::class);
    }

        public function music()
    {
        return $this->hasOne(InvitationMusic::class);
    }
    
        public function giftAccounts()
    {
        return $this->hasMany(GiftAccount::class);
    }

        public function settings()
    {
        return $this->hasOne(InvitationSetting::class);
    }
    
        public function guests()
    {
        return $this->hasMany(Guest::class);
    }

        public function rsvps()
    {
        return $this->hasMany(Rsvp::class);
    }

    public function wishes()
    {
        return $this->hasMany(Wish::class);
    }

        public function visits()
    {
        return $this->hasMany(GuestVisit::class);
    }

    public function domains()
    {
        return $this->hasMany(InvitationDomain::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment()
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function isPaid(): bool
    {
        return $this->payments()->where('status', 'verified')->exists();
    }
}