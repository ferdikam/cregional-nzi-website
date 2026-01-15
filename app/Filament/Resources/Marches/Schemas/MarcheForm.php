<?php

namespace App\Filament\Resources\Marches\Schemas;

use App\Enums\MarcheStatus;
use App\Enums\MarcheType;
use App\Models\Marche;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TimePicker;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class MarcheForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Informations générales')
                            ->schema([
                                TextInput::make('reference')
                                    ->label('Référence')
                                    ->required()
                                    ->maxLength(50)
                                    ->unique(Marche::class, 'reference', ignoreRecord: true)
                                    ->placeholder('AO-2024-001'),

                                TextInput::make('title')
                                    ->label('Objet du marché')
                                    ->required()
                                    ->maxLength(255)
                                    ->columnSpanFull()
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', \Str::slug($state))),

                                Hidden::make('slug'),

                                Textarea::make('description')
                                    ->label('Description')
                                    ->rows(3)
                                    ->columnSpanFull(),

                                RichEditor::make('content')
                                    ->label('Détails du marché')
                                    ->columnSpanFull()
                                    ->fileAttachmentsDirectory('marches/attachments'),
                            ]),

                        Section::make('Dossier de consultation')
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('dossier')
                                    ->label('Dossier principal')
                                    ->collection('dossier')
                                    ->acceptedFileTypes(['application/pdf', 'application/zip'])
                                    ->maxSize(50000),

                                SpatieMediaLibraryFileUpload::make('documents')
                                    ->label('Documents complémentaires')
                                    ->collection('documents')
                                    ->multiple()
                                    ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document']),
                            ]),

                        Section::make('Lots')
                            ->schema([
                                Repeater::make('lots')
                                    ->label('Lots')
                                    ->schema([
                                        TextInput::make('numero')
                                            ->label('N° lot')
                                            ->required(),
                                        TextInput::make('designation')
                                            ->label('Désignation')
                                            ->required()
                                            ->columnSpan(2),
                                        TextInput::make('montant')
                                            ->label('Montant estimé')
                                            ->numeric()
                                            ->prefix('FCFA'),
                                    ])
                                    ->columns(4)
                                    ->defaultItems(0)
                                    ->collapsible()
                                    ->columnSpanFull(),
                            ])
                            ->collapsible(),
                    ])
                    ->columnSpan(['lg' => 2]),

                Group::make()
                    ->schema([
                        Section::make('Classification')
                            ->schema([
                                Select::make('type')
                                    ->label('Type de marché')
                                    ->options(MarcheType::class)
                                    ->required()
                                    ->native(false),

                                Select::make('status')
                                    ->label('Statut')
                                    ->options(MarcheStatus::class)
                                    ->default(MarcheStatus::DRAFT)
                                    ->required()
                                    ->native(false),

                                Select::make('categorie')
                                    ->label('Catégorie')
                                    ->options([
                                        'Travaux' => 'Travaux',
                                        'Fournitures' => 'Fournitures',
                                        'Services' => 'Services',
                                        'Études' => 'Études',
                                        'Prestations intellectuelles' => 'Prestations intellectuelles',
                                    ])
                                    ->native(false),
                            ]),

                        Section::make('Budget')
                            ->schema([
                                TextInput::make('budget_estime')
                                    ->label('Budget estimé')
                                    ->numeric()
                                    ->prefix('FCFA')
                                    ->maxValue(999999999999),
                            ]),

                        Section::make('Calendrier')
                            ->schema([
                                DatePicker::make('date_publication')
                                    ->label('Date de publication')
                                    ->native(false),

                                DatePicker::make('date_limite')
                                    ->label('Date limite de dépôt')
                                    ->native(false)
                                    ->required(),

                                TimePicker::make('heure_limite')
                                    ->label('Heure limite')
                                    ->native(false)
                                    ->seconds(false),

                                DatePicker::make('date_ouverture')
                                    ->label('Date d\'ouverture des plis')
                                    ->native(false),
                            ]),

                        Section::make('Contact')
                            ->schema([
                                TextInput::make('lieu_depot')
                                    ->label('Lieu de dépôt')
                                    ->maxLength(200),

                                TextInput::make('contact_email')
                                    ->label('Email de contact')
                                    ->email()
                                    ->maxLength(150),

                                TextInput::make('contact_telephone')
                                    ->label('Téléphone')
                                    ->tel()
                                    ->maxLength(20),
                            ])
                            ->collapsible(),

                        Section::make('Attribution')
                            ->schema([
                                TextInput::make('attributaire')
                                    ->label('Attributaire')
                                    ->maxLength(200),

                                TextInput::make('montant_attribution')
                                    ->label('Montant d\'attribution')
                                    ->numeric()
                                    ->prefix('FCFA'),

                                DatePicker::make('date_attribution')
                                    ->label('Date d\'attribution')
                                    ->native(false),

                                SpatieMediaLibraryFileUpload::make('avis_attribution')
                                    ->label('Avis d\'attribution')
                                    ->collection('avis_attribution')
                                    ->acceptedFileTypes(['application/pdf']),
                            ])
                            ->collapsible()
                            ->collapsed(),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])
            ->columns(3);
    }
}
