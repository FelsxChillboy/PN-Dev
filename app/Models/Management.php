<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Management extends Model
{
    protected $fillable = [
        'name',
        'position',
        'photo',
        'ekta',
        'display_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function getPhotoUrlAttribute(): string
    {
        if (!$this->photo) {
            return '';
        }
        if (str_starts_with($this->photo, 'http')) {
            return $this->photo;
        }
        return Storage::url($this->photo);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('display_order');
    }
}
