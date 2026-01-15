<?php

namespace App\Filament\Resources\Marches\Pages;

use App\Filament\Resources\Marches\MarcheResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewMarche extends ViewRecord
{
    protected static string $resource = MarcheResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
