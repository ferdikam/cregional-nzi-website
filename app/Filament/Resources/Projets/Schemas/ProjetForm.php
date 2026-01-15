<?php

namespace App\Filament\Resources\Projets\Schemas;

use App\Enums\ProjetCategory;
use App\Enums\PublicationStatus;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProjetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('title')
                    ->required(),
                TextInput::make('slug')
                    ->required(),
                TextInput::make('reference'),
                Textarea::make('description')
                    ->columnSpanFull(),
                Textarea::make('content')
                    ->columnSpanFull(),
                Select::make('category')
                    ->options(ProjetCategory::class)
                    ->required(),
                Select::make('status')
                    ->options(PublicationStatus::class)
                    ->default('draft')
                    ->required(),
                TextInput::make('budget')
                    ->numeric(),
                TextInput::make('currency')
                    ->required()
                    ->default('XOF'),
                TextInput::make('progress')
                    ->required()
                    ->numeric()
                    ->default(0),
                DatePicker::make('date_debut'),
                DatePicker::make('date_fin'),
                TextInput::make('maitre_ouvrage'),
                TextInput::make('maitre_oeuvre'),
                TextInput::make('partenaire'),
                TextInput::make('localisation'),
                TextInput::make('latitude')
                    ->numeric(),
                TextInput::make('longitude')
                    ->numeric(),
                Toggle::make('is_featured')
                    ->required(),
                TextInput::make('objectifs'),
                TextInput::make('resultats'),
                TextInput::make('meta'),
            ]);
    }
}
