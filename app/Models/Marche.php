<?php

namespace App\Models;

use App\Enums\MarcheStatus;
use App\Enums\MarcheType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Marche extends Model implements HasMedia
{
    use HasSlug, SoftDeletes, InteractsWithMedia;

    protected $casts = [
        'type' => MarcheType::class,
        'status' => MarcheStatus::class,
        'budget_estime' => 'decimal:2',
        'montant_attribution' => 'decimal:2',
        'date_publication' => 'date',
        'date_limite' => 'date',
        'heure_limite' => 'datetime:H:i',
        'date_ouverture' => 'date',
        'date_attribution' => 'date',
        'views_count' => 'integer',
        'downloads_count' => 'integer',
        'lots' => 'array',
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
        $this->addMediaCollection('dossier')
            ->singleFile()
            ->acceptsMimeTypes(['application/pdf', 'application/zip']);

        $this->addMediaCollection('documents')
            ->acceptsMimeTypes([
                'application/pdf',
                'application/msword',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            ]);

        $this->addMediaCollection('avis_attribution')
            ->singleFile()
            ->acceptsMimeTypes(['application/pdf']);
    }

    public function scopeOpen($query)
    {
        return $query->where('status', MarcheStatus::OPEN)
            ->where('date_limite', '>=', now()->startOfDay());
    }

    public function scopeClosed($query)
    {
        return $query->where('status', MarcheStatus::CLOSED)
            ->orWhere(function ($q) {
                $q->where('status', MarcheStatus::OPEN)
                    ->where('date_limite', '<', now()->startOfDay());
            });
    }

    public function scopeByType($query, MarcheType $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByCategory($query, string $categorie)
    {
        return $query->where('categorie', $categorie);
    }

    public function scopeRecent($query)
    {
        return $query->orderByDesc('date_publication');
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->date_limite && $this->date_limite->isPast();
    }

    public function getDaysRemainingAttribute(): ?int
    {
        if (!$this->date_limite) {
            return null;
        }

        $days = now()->startOfDay()->diffInDays($this->date_limite->startOfDay(), false);

        return max(0, $days);
    }

    public function getFormattedBudgetAttribute(): string
    {
        if (!$this->budget_estime) {
            return 'Non défini';
        }

        return number_format($this->budget_estime, 0, ',', ' ') . ' ' . $this->currency;
    }

    public function getStatusColorAttribute(): string
    {
        if ($this->is_expired && $this->status === MarcheStatus::OPEN) {
            return 'danger';
        }

        return $this->status->getColor();
    }

    public function incrementViews(): void
    {
        $this->increment('views_count');
    }

    public function incrementDownloads(): void
    {
        $this->increment('downloads_count');
    }

    public function getDossierUrlAttribute(): ?string
    {
        $media = $this->getFirstMedia('dossier');
        return $media ? $media->getUrl() : null;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
