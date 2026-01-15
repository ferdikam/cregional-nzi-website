<?php

namespace App\Models;

use App\Enums\DocumentType;
use App\Enums\PublicationStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Document extends Model implements HasMedia
{
    use HasSlug, SoftDeletes, InteractsWithMedia;

    protected $casts = [
        'type' => DocumentType::class,
        'status' => PublicationStatus::class,
        'document_date' => 'date',
        'downloads_count' => 'integer',
        'views_count' => 'integer',
        'is_public' => 'boolean',
        'is_featured' => 'boolean',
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
        $this->addMediaCollection('file')
            ->singleFile()
            ->acceptsMimeTypes([
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/vnd.ms-excel',
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]);

        $this->addMediaCollection('thumbnail')
            ->singleFile()
            ->acceptsMimeTypes(['image/jpeg', 'image/png', 'image/webp']);
    }

    public function scopePublished($query)
    {
        return $query->where('status', PublicationStatus::PUBLISHED);
    }

    public function scopePublic($query)
    {
        return $query->where('is_public', true);
    }

    public function scopeByType($query, DocumentType $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByYear($query, string $year)
    {
        return $query->where('annee', $year);
    }

    public function scopeRecent($query)
    {
        return $query->orderByDesc('document_date');
    }

    public function incrementDownloads(): void
    {
        $this->increment('downloads_count');
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    public function getFileUrlAttribute(): ?string
    {
        $media = $this->getFirstMedia('file');
        return $media ? $media->getUrl() : null;
    }

    public function getFileSizeAttribute(): ?string
    {
        $media = $this->getFirstMedia('file');

        if (!$media) {
            return null;
        }

        $bytes = $media->size;

        if ($bytes >= 1048576) {
            return round($bytes / 1048576, 2) . ' MB';
        }

        return round($bytes / 1024, 2) . ' KB';
    }

    public function getFileExtensionAttribute(): ?string
    {
        $media = $this->getFirstMedia('file');
        return $media ? strtoupper($media->extension) : null;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
