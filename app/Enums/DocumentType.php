<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum DocumentType: string implements HasLabel, HasColor, HasIcon
{
    case DELIBERATION = 'deliberation';
    case RAPPORT = 'rapport';
    case BUDGET = 'budget';
    case FORMULAIRE = 'formulaire';
    case REGLEMENT = 'reglement';
    case AUTRE = 'autre';

    public function getLabel(): string
    {
        return match ($this) {
            self::DELIBERATION => 'Délibération',
            self::RAPPORT => 'Rapport',
            self::BUDGET => 'Document budgétaire',
            self::FORMULAIRE => 'Formulaire',
            self::REGLEMENT => 'Règlement',
            self::AUTRE => 'Autre',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::DELIBERATION => 'purple',
            self::RAPPORT => 'success',
            self::BUDGET => 'info',
            self::FORMULAIRE => 'warning',
            self::REGLEMENT => 'danger',
            self::AUTRE => 'gray',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::DELIBERATION => 'heroicon-o-document-text',
            self::RAPPORT => 'heroicon-o-chart-bar',
            self::BUDGET => 'heroicon-o-currency-euro',
            self::FORMULAIRE => 'heroicon-o-clipboard-document-list',
            self::REGLEMENT => 'heroicon-o-scale',
            self::AUTRE => 'heroicon-o-document',
        };
    }
}
