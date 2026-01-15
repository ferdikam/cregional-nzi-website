<?php

namespace App\Filament\Resources\Marches\Tables;

use App\Enums\MarcheStatus;
use App\Enums\MarcheType;
use App\Models\Marche;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class MarchesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('reference')
                    ->label('Référence')
                    ->searchable()
                    ->sortable()
                    ->copyable(),

                TextColumn::make('title')
                    ->label('Objet')
                    ->searchable()
                    ->sortable()
                    ->limit(50)
                    ->tooltip(fn (Marche $record) => $record->title),

                TextColumn::make('type')
                    ->label('Type')
                    ->badge()
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Statut')
                    ->badge()
                    ->sortable(),

                TextColumn::make('categorie')
                    ->label('Catégorie')
                    ->toggleable(),

                TextColumn::make('budget_estime')
                    ->label('Budget')
                    ->numeric()
                    ->money('XOF')
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('date_limite')
                    ->label('Date limite')
                    ->date('d/m/Y')
                    ->sortable()
                    ->color(fn (Marche $record) => $record->is_expired ? 'danger' : 'success'),

                TextColumn::make('views_count')
                    ->label('Vues')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),
            ])
            ->filters([
                SelectFilter::make('type')
                    ->label('Type')
                    ->options(MarcheType::class),

                SelectFilter::make('status')
                    ->label('Statut')
                    ->options(MarcheStatus::class),

                SelectFilter::make('categorie')
                    ->label('Catégorie')
                    ->options([
                        'Travaux' => 'Travaux',
                        'Fournitures' => 'Fournitures',
                        'Services' => 'Services',
                        'Études' => 'Études',
                    ]),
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
            ]);
    }
}
