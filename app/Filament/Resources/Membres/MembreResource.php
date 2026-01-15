<?php

namespace App\Filament\Resources\Membres;

use App\Filament\Resources\Membres\Pages\CreateMembre;
use App\Filament\Resources\Membres\Pages\EditMembre;
use App\Filament\Resources\Membres\Pages\ListMembres;
use App\Filament\Resources\Membres\Pages\ViewMembre;
use App\Filament\Resources\Membres\Schemas\MembreForm;
use App\Filament\Resources\Membres\Schemas\MembreInfolist;
use App\Filament\Resources\Membres\Tables\MembresTable;
use App\Models\Membre;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MembreResource extends Resource
{
    protected static ?string $model = Membre::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-group';

    protected static string|null|\UnitEnum $navigationGroup = 'Institution';

    protected static ?string $navigationLabel = 'Membres';

    protected static ?string $modelLabel = 'Membre';

    protected static ?string $pluralModelLabel = 'Membres';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return MembreForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MembreInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MembresTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMembres::route('/'),
            'create' => CreateMembre::route('/create'),
            'view' => ViewMembre::route('/{record}'),
            'edit' => EditMembre::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }
}
