<?php

namespace App\Models;

use App\Enums\PublicationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Evenement extends Model implements HasMedia
{
    use HasSlug, SoftDeletes, InteractsWithMedia;

    protected $casts = [
        'status' => PublicationStatus::class,
        'date_debut' => 'datetime',
        'date_fin' => 'datetime',
        'all_day' => 'boolean',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'is_featured' => 'boolean',
        'is_public' => 'boolean',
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

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('date_debut', '>=', now())
            ->orderBy('date_debut');
    }

    public function scopePast($query)
    {
        return $query->where('date_debut', '<', now())
            ->orderByDesc('date_debut');
    }

    public function scopeThisMonth($query)
    {
        return $query->whereBetween('date_debut', [
            now()->startOfMonth(),
            now()->endOfMonth(),
        ]);
    }

    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function getIsPastAttribute(): bool
    {
        return $this->date_debut->isPast();
    }

    public function getIsOngoingAttribute(): bool
    {
        $now = now();
        return $this->date_debut <= $now &&
            ($this->date_fin ? $this->date_fin >= $now : $this->date_debut->isToday());
    }

    public function getFormattedDateAttribute(): string
    {
        if ($this->all_day) {
            if ($this->date_fin && !$this->date_debut->isSameDay($this->date_fin)) {
                return $this->date_debut->format('d/m/Y') . ' - ' . $this->date_fin->format('d/m/Y');
            }
            return $this->date_debut->format('d/m/Y');
        }

        if ($this->date_fin && !$this->date_debut->isSameDay($this->date_fin)) {
            return $this->date_debut->format('d/m/Y H:i') . ' - ' . $this->date_fin->format('d/m/Y H:i');
        }

        if ($this->date_fin) {
            return $this->date_debut->format('d/m/Y H:i') . ' - ' . $this->date_fin->format('H:i');
        }

        return $this->date_debut->format('d/m/Y H:i');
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
