<?php

namespace App\Filament\Resources\Membres\Schemas;

use App\Models\Membre;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class MembreInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('civilite')
                    ->placeholder('-'),
                TextEntry::make('nom'),
                TextEntry::make('prenoms'),
                TextEntry::make('slug'),
                TextEntry::make('fonction'),
                TextEntry::make('commission')
                    ->placeholder('-'),
                TextEntry::make('parti_politique')
                    ->placeholder('-'),
                TextEntry::make('date_naissance')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('lieu_naissance')
                    ->placeholder('-'),
                TextEntry::make('biographie')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('email')
                    ->label('Email address')
                    ->placeholder('-'),
                TextEntry::make('telephone')
                    ->placeholder('-'),
                TextEntry::make('debut_mandat')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('fin_mandat')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('order')
                    ->numeric(),
                IconEntry::make('is_bureau')
                    ->boolean(),
                IconEntry::make('is_active')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Membre $record): bool => $record->trashed()),
            ]);
    }
}
