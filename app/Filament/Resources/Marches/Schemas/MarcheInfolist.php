<?php

namespace App\Filament\Resources\Marches\Schemas;

use App\Models\Marche;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class MarcheInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('title'),
                TextEntry::make('slug'),
                TextEntry::make('reference'),
                TextEntry::make('description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('content')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('type')
                    ->badge(),
                TextEntry::make('status')
                    ->badge(),
                TextEntry::make('categorie')
                    ->placeholder('-'),
                TextEntry::make('budget_estime')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('currency'),
                TextEntry::make('date_publication')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('date_limite')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('heure_limite')
                    ->time()
                    ->placeholder('-'),
                TextEntry::make('date_ouverture')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('lieu_depot')
                    ->placeholder('-'),
                TextEntry::make('contact_email')
                    ->placeholder('-'),
                TextEntry::make('contact_telephone')
                    ->placeholder('-'),
                TextEntry::make('attributaire')
                    ->placeholder('-'),
                TextEntry::make('montant_attribution')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('date_attribution')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('motif_annulation')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('views_count')
                    ->numeric(),
                TextEntry::make('downloads_count')
                    ->numeric(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('deleted_at')
                    ->dateTime()
                    ->visible(fn (Marche $record): bool => $record->trashed()),
            ]);
    }
}
