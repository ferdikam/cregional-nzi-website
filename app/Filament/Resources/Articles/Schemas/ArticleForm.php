<?php

namespace App\Filament\Resources\Articles\Schemas;

use App\Enums\PublicationStatus;
use App\Models\Article;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Group;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Group::make()
                    ->schema([
                        Section::make('Contenu')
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
                                    ->unique(Article::class, 'slug', ignoreRecord: true),

                                Textarea::make('excerpt')
                                    ->label('Extrait')
                                    ->rows(3)
                                    ->maxLength(500)
                                    ->helperText('Résumé court de l\'article (max 500 caractères)'),

                                RichEditor::make('content')
                                    ->label('Contenu')
                                    ->required()
                                    ->columnSpanFull()
                                    ->fileAttachmentsDirectory('articles/attachments')
                                    ->toolbarButtons([
                                        'attachFiles',
                                        'blockquote',
                                        'bold',
                                        'bulletList',
                                        'codeBlock',
                                        'h2',
                                        'h3',
                                        'italic',
                                        'link',
                                        'orderedList',
                                        'redo',
                                        'strike',
                                        'underline',
                                        'undo',
                                    ]),
                            ]),

                        Section::make('Médias')
                            ->schema([
                                SpatieMediaLibraryFileUpload::make('featured_image')
                                    ->label('Image à la une')
                                    ->collection('featured_image')
                                    ->image()
                                    ->imageEditor()
                                    ->imageEditorAspectRatios([
                                        '16:9',
                                        '4:3',
                                        '1:1',
                                    ])
                                    ->responsiveImages(),

                                SpatieMediaLibraryFileUpload::make('gallery')
                                    ->label('Galerie')
                                    ->collection('gallery')
                                    ->multiple()
                                    ->reorderable()
                                    ->image()
                                    ->maxFiles(10),
                            ]),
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

                                DateTimePicker::make('published_at')
                                    ->label('Date de publication')
                                    ->default(now())
                                    ->native(false),

                                Toggle::make('is_featured')
                                    ->label('À la une')
                                    ->helperText('Afficher dans les articles en vedette'),

                                Toggle::make('is_pinned')
                                    ->label('Épinglé')
                                    ->helperText('Garder en tête de liste'),
                            ]),

                        Section::make('Organisation')
                            ->schema([
                                Select::make('category_id')
                                    ->label('Catégorie')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->createOptionForm([
                                        TextInput::make('name')
                                            ->label('Nom')
                                            ->required(),
                                        ColorPicker::make('color')
                                            ->label('Couleur')
                                            ->default('#e87a2b'),
                                    ]),

                                Select::make('author_id')
                                    ->label('Auteur')
                                    ->relationship('author', 'name')
                                    ->default(auth()->id())
                                    ->searchable()
                                    ->preload(),
                            ]),

                        Section::make('Statistiques')
                            ->schema([
                                TextEntry::make('views_count')
                                    ->label('Nombre de vues')
                                    ->default(fn (Article $record): string =>
                                    number_format($record->views_count ?? 0)),

                                TextEntry::make('created_at')
                                    ->label('Créé le')
                                    ->default(fn (Article $record): string =>
                                        $record->created_at?->format('d/m/Y H:i') ?? '-'),

                                TextEntry::make('updated_at')
                                    ->label('Modifié le')
                                    ->default(fn (Article $record): string =>
                                        $record->updated_at?->format('d/m/Y H:i') ?? '-'),
                            ])
                            ->hidden(fn (?Article $record) => $record === null),
                    ])
                    ->columnSpan(['lg' => 1]),
            ])->columns(3);
    }
}
