<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Membre extends Model implements HasMedia
{
    use  HasSlug, SoftDeletes, InteractsWithMedia;

    protected $casts = [
        'date_naissance' => 'date',
        'debut_mandat' => 'date',
        'fin_mandat' => 'date',
        'is_bureau' => 'boolean',
        'is_active' => 'boolean',
        'order' => 'integer',
        'meta' => 'array',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom(['prenoms', 'nom'])
            ->saveSlugsTo('slug');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('photo')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(150)
            ->height(150)
            ->sharpen(10)
            ->performOnCollections('photo');

        $this->addMediaConversion('medium')
            ->width(300)
            ->height(300)
            ->performOnCollections('photo');

        $this->addMediaConversion('large')
            ->width(600)
            ->height(600)
            ->performOnCollections('photo');
    }

    public function commissions(): BelongsToMany
    {
        return $this->belongsToMany(Commission::class)
            ->withPivot('role')
            ->withTimestamps();
    }

    public function getNomCompletAttribute(): string
    {
        $parts = array_filter([
            $this->civilite,
            $this->prenoms,
            $this->nom,
        ]);

        return implode(' ', $parts);
    }

    public function getPhotoUrlAttribute(): ?string
    {
        $media = $this->getFirstMedia('photo');
        return $media ? $media->getUrl('medium') : null;
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeBureau($query)
    {
        return $query->where('is_bureau', true);
    }

    public function scopeConseillers($query)
    {
        return $query->where('is_bureau', false);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('nom');
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
