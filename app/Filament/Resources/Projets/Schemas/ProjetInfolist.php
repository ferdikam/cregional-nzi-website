<?php

namespace App\Filament\Resources\Projets\Schemas;

use App\Models\Projet;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class ProjetInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title'),
                TextEntry::make('slug'),
                TextEntry::make('reference')
                    ->placeholder('-'),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('content')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('category')
                    ->badge(),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('budget')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('currency'),
                TextEntry::make('progress')
                    ->numeric(),
                TextEntry::make('date_debut')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('date_fin')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('maitre_ouvrage')
                    ->placeholder('-'),
                TextEntry::make('maitre_oeuvre')
                    ->placeholder('-'),
                TextEntry::make('partenaire')
                    ->placeholder('-'),
                TextEntry::make('localisation')
                    ->placeholder('-'),
                TextEntry::make('latitude')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('longitude')
                    ->numeric()
                    ->placeholder('-'),
                IconEntry::make('is_featured')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Projet $record): bool => $record->trashed()),
            ]);
    }
}
