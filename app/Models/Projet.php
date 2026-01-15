<?php

namespace App\Models;

use App\Enums\ProjetCategory;
use App\Enums\PublicationStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Projet extends Model implements HasMedia
{
    use HasSlug, SoftDeletes, InteractsWithMedia;


    protected $casts = [
        'category' => ProjetCategory::class,
        'status' => PublicationStatus::class,
        'budget' => 'decimal:2',
        'progress' => 'integer',
        'date_debut' => 'date',
        'date_fin' => 'date',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_featured' => 'boolean',
        'objectifs' => 'array',
        'resultats' => 'array',
        'meta' => 'array',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('featured_image')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);

        $this->addMediaCollection('gallery');

        $this->addMediaCollection('documents')
            ->acceptsMimeTypes(['application/pdf']);
    }

    public function registerMediaConversions(Media $media = null): void
    {
        $this->addMediaConversion('thumb')
            ->width(400)
            ->height(300)
            ->sharpen(10)
            ->performOnCollections('featured_image', 'gallery');

        $this->addMediaConversion('medium')
            ->width(800)
            ->height(600)
            ->performOnCollections('featured_image', 'gallery');
    }

    public function scopePublished($query)
    {
        return $query->where('status', PublicationStatus::PUBLISHED);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopeByCategory($query, ProjetCategory $category)
    {
        return $query->where('category', $category);
    }

    public function scopeInProgress($query)
    {
        return $query->where('progress', '<', 100)
            ->where('progress', '>', 0);
    }

    public function scopeCompleted($query)
    {
        return $query->where('progress', 100);
    }

    public function getFormattedBudgetAttribute(): string
    {
        if (!$this->budget) {
            return 'Non défini';
        }

        return number_format($this->budget, 0, ',', ' ') . ' ' . $this->currency;
    }

    public function getProgressColorAttribute(): string
    {
        return match (true) {
            $this->progress >= 75 => 'success',
            $this->progress >= 50 => 'info',
            $this->progress >= 25 => 'warning',
            default => 'danger',
        };
    }

    public function getFeaturedImageUrl(string $conversion = ''): ?string
    {
        $media = $this->getFirstMedia('featured_image');

        if (!$media) {
            return null;
        }

        return $conversion ? $media->getUrl($conversion) : $media->getUrl();
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
