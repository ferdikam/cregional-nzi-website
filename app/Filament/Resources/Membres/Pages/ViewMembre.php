<?php

namespace App\Filament\Resources\Membres\Pages;

use App\Filament\Resources\Membres\MembreResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewMembre extends ViewRecord
{
    protected static string $resource = MembreResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
