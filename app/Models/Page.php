<?php

namespace App\Models;

use App\Enums\PublicationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\MediaLibrary\MediaCollections\Models\Media;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Page extends Model implements HasMedia
{
    use HasSlug, SoftDeletes, InteractsWithMedia;

    protected $casts = [
        'status' => PublicationStatus::class,
        'order' => 'integer',
        'show_in_menu' => 'boolean',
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

        $this->addMediaConversion('large')
            ->width(1200)
            ->height(800)
            ->performOnCollections('featured_image');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Page::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(Page::class, 'parent_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', PublicationStatus::PUBLISHED);
    }

    public function scopeInMenu($query, ?string $position = null)
    {
        $query = $query->where('show_in_menu', true);

        if ($position) {
            $query->where('menu_position', $position);
        }

        return $query->orderBy('order');
    }

    public function scopeRoots($query)
    {
        return $query->whereNull('parent_id');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order')->orderBy('title');
    }

    public function getFullSlugAttribute(): string
    {
        $slugs = collect([$this->slug]);
        $parent = $this->parent;

        while ($parent) {
            $slugs->prepend($parent->slug);
            $parent = $parent->parent;
        }

        return $slugs->implode('/');
    }

    public function getBreadcrumbsAttribute(): array
    {
        $breadcrumbs = [['title' => $this->title, 'slug' => $this->slug]];
        $parent = $this->parent;

        while ($parent) {
            array_unshift($breadcrumbs, ['title' => $parent->title, 'slug' => $parent->slug]);
            $parent = $parent->parent;
        }

        return $breadcrumbs;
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
