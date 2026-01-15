<?php

namespace App\Filament\Resources\Membres\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class MembreForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Identité')
                            ->schema([
                                Grid::make(3)
                                    ->schema([
                                        Select::make('civilite')
                                            ->label('Civilité')
                                            ->options([
                                                'M.' => 'Monsieur',
                                                'Mme' => 'Madame',
                                                'Dr' => 'Docteur',
                                                'Pr' => 'Professeur',
                                                'Me' => 'Maître',
                                            ])
                                            ->native(false),

                                        TextInput::make('nom')
                                            ->label('Nom')
                                            ->required()
                                            ->maxLength(100),

                                        TextInput::make('prenoms')
                                            ->label('Prénoms')
                                            ->required()
                                            ->maxLength(150),
                                    ]),

                                Grid::make(2)
                                    ->schema([
                                        DatePicker::make('date_naissance')
                                            ->label('Date de naissance')
                                            ->native(false)
                                            ->displayFormat('d/m/Y'),

                                        TextInput::make('lieu_naissance')
                                            ->label('Lieu de naissance')
                                            ->maxLength(100),
                                    ]),
                            ]),

                        Section::make('Mandat')
                            ->schema([
                                Select::make('fonction')
                                    ->label('Fonction')
                                    ->options([
                                        'Président' => 'Président',
                                        'Vice-Président' => 'Vice-Président',
                                        'Vice-Présidente' => 'Vice-Présidente',
                                        'Secrétaire Général' => 'Secrétaire Général',
                                        'Trésorier' => 'Trésorier',
                                        'Conseiller Régional' => 'Conseiller Régional',
                                        'Conseillère Régionale' => 'Conseillère Régionale',
                                    ])
                                    ->required()
                                    ->native(false),

                                TextInput::make('parti_politique')
                                    ->label('Parti politique')
                                    ->maxLength(100),

                                Grid::make(2)
                                    ->schema([
                                        DatePicker::make('debut_mandat')
                                            ->label('Début du mandat')
                                            ->native(false)
                                            ->displayFormat('d/m/Y'),

                                        DatePicker::make('fin_mandat')
                                            ->label('Fin du mandat')
                                            ->native(false)
                                            ->displayFormat('d/m/Y'),
                                    ]),

                                Select::make('commissions')
                                    ->label('Commissions')
                                    ->relationship('commissions', 'name')
                                    ->multiple()
                                    ->preload()
                                    ->searchable(),
                            ]),

                        Section::make('Biographie')
                            ->schema([
                                RichEditor::make('biographie')
                                    ->label('Biographie')
                                    ->toolbarButtons([
                                        'bold',
                                        'italic',
                                        'bulletList',
                                        'orderedList',
                                        'link',
                                    ])
                                    ->columnSpanFull(),
                            ]),
                    ])
                    ->columnSpan(['lg' => 2]),

                Group::make()
                    ->schema([
                        Section::make('Photo')
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('photo')
                                    ->label('Photo')
                                    ->collection('photo')
                                    ->image()
                                    ->imageEditor()
                                    ->imageEditorAspectRatios(['1:1'])
                                    ->responsiveImages()
                                    ->columnSpanFull(),
                            ]),

                        Section::make('Contact')
                            ->schema([
                                TextInput::make('email')
                                    ->label('Email')
                                    ->email()
                                    ->maxLength(150),

                                TextInput::make('telephone')
                                    ->label('Téléphone')
                                    ->tel()
                                    ->maxLength(20),
                            ]),

                        Section::make('Options')
                            ->schema([
                                Toggle::make('is_bureau')
                                    ->label('Membre du Bureau')
                                    ->helperText('Fait partie du Bureau Exécutif'),

                                Toggle::make('is_active')
                                    ->label('Actif')
                                    ->default(true),

                                TextInput::make('order')
                                    ->label('Ordre d\'affichage')
                                    ->numeric()
                                    ->default(0),
                            ]),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(3);
    }
}
