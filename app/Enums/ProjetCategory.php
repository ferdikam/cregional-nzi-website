<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum ProjetCategory: string implements HasLabel, HasColor, HasIcon
{
    case INFRASTRUCTURE = 'infrastructure';
    case EDUCATION = 'education';
    case SANTE = 'sante';
    case AGRICULTURE = 'agriculture';
    case ENVIRONNEMENT = 'environnement';
    case SOCIAL = 'social';
    case CULTURE = 'culture';
    case SPORT = 'sport';
    case NUMERIQUE = 'numerique';

    public function getLabel(): string
    {
        return match ($this) {
            self::INFRASTRUCTURE => 'Infrastructure',
            self::EDUCATION => 'Éducation',
            self::SANTE => 'Santé',
            self::AGRICULTURE => 'Agriculture',
            self::ENVIRONNEMENT => 'Environnement',
            self::SOCIAL => 'Social',
            self::CULTURE => 'Culture',
            self::SPORT => 'Sport',
            self::NUMERIQUE => 'Numérique',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::INFRASTRUCTURE => 'warning',
            self::EDUCATION => 'success',
            self::SANTE => 'purple',
            self::AGRICULTURE => 'lime',
            self::ENVIRONNEMENT => 'teal',
            self::SOCIAL => 'pink',
            self::CULTURE => 'orange',
            self::SPORT => 'cyan',
            self::NUMERIQUE => 'info',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::INFRASTRUCTURE => 'heroicon-o-building-office-2',
            self::EDUCATION => 'heroicon-o-academic-cap',
            self::SANTE => 'heroicon-o-heart',
            self::AGRICULTURE => 'heroicon-o-sun',
            self::ENVIRONNEMENT => 'heroicon-o-globe-americas',
            self::SOCIAL => 'heroicon-o-users',
            self::CULTURE => 'heroicon-o-paint-brush',
            self::SPORT => 'heroicon-o-trophy',
            self::NUMERIQUE => 'heroicon-o-cpu-chip',
        };
    }
}
