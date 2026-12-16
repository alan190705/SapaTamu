<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageFeature extends Model
{
    protected $fillable = [
        'package_id', 'feature_key', 'feature_label', 'value', 'is_included',
    ];

    protected $casts = ['is_included' => 'boolean'];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}