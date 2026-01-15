<?php

namespace App\Filament\Resources\Documents\Schemas;

use App\Enums\DocumentType;
use App\Enums\PublicationStatus;
use App\Models\Document;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class DocumentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Informations')
                            ->schema([
                                TextInput::make('title')
                                    ->label('Titre')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', \Str::slug($state))),

                                TextInput::make('slug')
                                    ->label('Slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(Document::class, 'slug', ignoreRecord: true),

                                TextInput::make('reference')
                                    ->label('Référence')
                                    ->maxLength(50)
                                    ->unique(Document::class, 'reference', ignoreRecord: true)
                                    ->placeholder('DEL-2024-001'),

                                Textarea::make('description')
                                    ->label('Description')
                                    ->rows(3)
                                    ->columnSpanFull(),
                            ]),

                        Section::make('Fichier')
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('file')
                                    ->label('Fichier')
                                    ->collection('file')
                                    ->required()
                                    ->acceptedFileTypes([
                                        'application/pdf',
                                        'application/msword',
                                        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                                        'application/vnd.ms-excel',
                                        'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                                    ])
                                    ->maxSize(20000)
                                    ->columnSpanFull(),

                                SpatieMediaLibraryFileUpload::make('thumbnail')
                                    ->label('Miniature (optionnel)')
                                    ->collection('thumbnail')
                                    ->image()
                                    ->imageEditor(),
                            ]),
                    ])
                    ->columnSpan(['lg' => 2]),

                Group::make()
                    ->schema([
                        Section::make('Classification')
                            ->schema([
                                Select::make('type')
                                    ->label('Type')
                                    ->options(DocumentType::class)
                                    ->required()
                                    ->native(false),

                                Select::make('status')
                                    ->label('Statut')
                                    ->options(PublicationStatus::class)
                                    ->default(PublicationStatus::DRAFT)
                                    ->required()
                                    ->native(false),

                                DatePicker::make('document_date')
                                    ->label('Date du document')
                                    ->native(false)
                                    ->default(now()),

                                TextInput::make('annee')
                                    ->label('Année')
                                    ->maxLength(4)
                                    ->default(now()->year),
                            ]),

                        Section::make('Options')
                            ->schema([
                                Toggle::make('is_public')
                                    ->label('Public')
                                    ->default(true)
                                    ->helperText('Accessible à tous les visiteurs'),

                                Toggle::make('is_featured')
                                    ->label('En vedette'),
                            ]),

                        Section::make('Statistiques')
                            ->schema([
                                TextEntry::make('downloads_count')
                                    ->label('Téléchargements')
                                    ->default(fn (Document $record): string =>
                                    number_format($record->downloads_count ?? 0)),

                                TextEntry::make('views_count')
                                    ->label('Vues')
                                    ->default(fn (Document $record): string =>
                                    number_format($record->views_count ?? 0)),
                            ])
                            ->hidden(fn (?Document $record) => $record === null),
                    ])
                    ->columnSpan(['lg' => 1]),
            ]);
    }
}
