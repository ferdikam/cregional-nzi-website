<?php

namespace App\Filament\Resources\Marches\Pages;

use App\Filament\Resources\Marches\MarcheResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMarches extends ListRecords
{
    protected static string $resource = MarcheResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
