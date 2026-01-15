<?php

namespace App\Filament\Resources\Membres\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SpatieMediaLibraryImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class MembresTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                SpatieMediaLibraryImageColumn::make('photo')
                    ->label('Photo')
                    ->collection('photo')
                    ->conversion('thumb')
                    ->circular(),

                TextColumn::make('nom_complet')
                    ->label('Nom complet')
                    ->searchable(['nom', 'prenoms'])
                    ->sortable(['nom']),

                TextColumn::make('fonction')
                    ->label('Fonction')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Président' => 'success',
                        'Vice-Président', 'Vice-Présidente' => 'info',
                        'Secrétaire Général' => 'warning',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('parti_politique')
                    ->label('Parti')
                    ->toggleable(),

                IconColumn::make('is_bureau')
                    ->label('Bureau')
                    ->boolean(),

                IconColumn::make('is_active')
                    ->label('Actif')
                    ->boolean(),

                TextColumn::make('order')
                    ->label('Ordre')
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('fonction')
                    ->label('Fonction')
                    ->options([
                        'Président' => 'Président',
                        'Vice-Président' => 'Vice-Président',
                        'Vice-Présidente' => 'Vice-Présidente',
                        'Secrétaire Général' => 'Secrétaire Général',
                        'Trésorier' => 'Trésorier',
                        'Conseiller Régional' => 'Conseiller Régional',
                        'Conseillère Régionale' => 'Conseillère Régionale',
                    ]),

                TernaryFilter::make('is_bureau')
                    ->label('Membre du Bureau'),

                TernaryFilter::make('is_active')
                    ->label('Actif'),
                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('order')
            ->reorderable('order');
    }
}
