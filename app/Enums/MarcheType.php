<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasIcon;
use Filament\Support\Contracts\HasLabel;

enum MarcheType: string implements HasLabel, HasColor, HasIcon
{
    case APPEL_OFFRES = 'appel_offres';
    case CONSULTATION = 'consultation';
    case GRE_A_GRE = 'gre_a_gre';
    case DEMANDE_COTATION = 'demande_cotation';

    public function getLabel(): string
    {
        return match ($this) {
            self::APPEL_OFFRES => 'Appel d\'offres ouvert',
            self::CONSULTATION => 'Consultation restreinte',
            self::GRE_A_GRE => 'Gré à gré',
            self::DEMANDE_COTATION => 'Demande de cotation',
        };
    }

    public function getColor(): string|array|null
    {
        return match ($this) {
            self::APPEL_OFFRES => 'success',
            self::CONSULTATION => 'info',
            self::GRE_A_GRE => 'warning',
            self::DEMANDE_COTATION => 'purple',
        };
    }

    public function getIcon(): ?string
    {
        return match ($this) {
            self::APPEL_OFFRES => 'heroicon-o-megaphone',
            self::CONSULTATION => 'heroicon-o-user-group',
            self::GRE_A_GRE => 'heroicon-o-hand-raised',
            self::DEMANDE_COTATION => 'heroicon-o-calculator',
        };
    }
}
