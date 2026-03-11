<?php

namespace App\Filament\Resources\Projets\Schemas;

use App\Enums\ProjetCategory;
use App\Enums\PublicationStatus;
use App\Models\Projet;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class ProjetForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Informations générales')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Titre du projet')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', \Str::slug($state))),

                                TextInput::make('slug')
                                    ->label('Slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(Projet::class, 'slug', ignoreRecord: true),

                                TextInput::make('reference')
                                    ->label('Référence')
                                    ->maxLength(50)
                                    ->unique(Projet::class, 'reference', ignoreRecord: true)
                                    ->placeholder('PRJ-2024-001'),

                                Textarea::make('description')
                                    ->label('Description courte')
                                    ->rows(3)
                                    ->maxLength(500),

                                RichEditor::make('content')
                                    ->label('Description détaillée')
                                    ->columnSpanFull()
                                    ->fileAttachmentsDirectory('projets/attachments'),
                            ]),

                        Section::make('Objectifs et Résultats')
                            ->schema([
                                Repeater::make('objectifs')
                                    ->label('Objectifs')
                                    ->simple(
                                        TextInput::make('objectif')
                                            ->required()
                                    )
                                    ->defaultItems(0)
                                    ->reorderable()
                                    ->columnSpanFull(),

                                Repeater::make('resultats')
                                    ->label('Résultats attendus')
                                    ->simple(
                                        TextInput::make('resultat')
                                            ->required()
                                    )
                                    ->defaultItems(0)
                                    ->reorderable()
                                    ->columnSpanFull(),
                            ])
                            ->collapsible(),

                        Section::make('Médias')
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('featured_image')
                                    ->label('Image principale')
                                    ->collection('featured_image')
                                    ->image()
                                    ->imageEditor(),

                                SpatieMediaLibraryFileUpload::make('gallery')
                                    ->label('Galerie')
                                    ->collection('gallery')
                                    ->multiple()
                                    ->reorderable()
                                    ->image()
                                    ->maxFiles(10),

                                SpatieMediaLibraryFileUpload::make('documents')
                                    ->label('Documents')
                                    ->collection('documents')
                                    ->multiple()
                                    ->acceptedFileTypes(['application/pdf']),
                            ])
                            ->collapsible(),
                    ])
                    ->columnSpan(['lg' => 2]),

                Group::make()
                    ->schema([
                        Section::make('Statut')
                            ->schema([
                                Select::make('status')
                                    ->label('Statut')
                                    ->options(PublicationStatus::class)
                                    ->default(PublicationStatus::DRAFT)
                                    ->required()
                                    ->native(false),

                                Select::make('category')
                                    ->label('Catégorie')
                                    ->options(ProjetCategory::class)
                                    ->required()
                                    ->native(false),

                                Toggle::make('is_featured')
                                    ->label('Projet en vedette'),
                            ]),

                        Section::make('Budget & Financement')
                            ->schema([
                                TextInput::make('budget')
                                    ->label('Budget')
                                    ->numeric()
                                    ->prefix('FCFA')
                                    ->maxValue(999999999999),

                                TextInput::make('partenaire')
                                    ->label('Partenaire/Bailleur')
                                    ->maxLength(150),

                                TextInput::make('maitre_ouvrage')
                                    ->label('Maître d\'ouvrage')
                                    ->maxLength(150)
                                    ->default('Conseil Régional du N\'Zi'),

                                TextInput::make('maitre_oeuvre')
                                    ->label('Maître d\'œuvre')
                                    ->maxLength(150),
                            ]),

                        Section::make('Calendrier')
                            ->schema([
                                DatePicker::make('date_debut')
                                    ->label('Date de début')
                                    ->native(false),

                                DatePicker::make('date_fin')
                                    ->label('Date de fin prévue')
                                    ->native(false),

                                TextInput::make('progress')
                                    ->label('Avancement (%)')
                                    ->numeric()
                                    ->minValue(0)
                                    ->maxValue(100)
                                    ->default(0)
                                    ->suffix('%'),
                            ]),

                        Section::make('Localisation')
                            ->schema([
                                TextInput::make('localisation')
                                    ->label('Localisation')
                                    ->maxLength(200),
                            ])
                            ->collapsible(),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])->columns(3);
    }
}
