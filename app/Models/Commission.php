<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Commission extends Model
{
    use HasSlug;


    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    public function president(): BelongsTo
    {
        return $this->belongsTo(Membre::class, 'president_id');
    }

    public function membres(): BelongsToMany
    {
        return $this->belongsToMany(Membre::class)
            ->withPivot('role')
            ->withTimestamps();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('name');
    }

    public function getMembresCountAttribute(): int
    {
        return $this->membres()->count();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
