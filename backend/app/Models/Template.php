<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Template extends Model
{
    protected $fillable = [
        'template_category_id', 'name', 'slug', 'description',
        'preview_image', 'view_path', 'is_premium', 'is_active',
    ];

    protected $casts = [
        'is_premium' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function category()
    {
        return $this->belongsTo(TemplateCategory::class, 'template_category_id');
    }

    public function invitations()
    {
        return $this->hasMany(Invitation::class);
    }
}