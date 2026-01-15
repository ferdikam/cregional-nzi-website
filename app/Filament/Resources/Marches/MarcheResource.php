<?php

namespace App\Filament\Resources\Marches;

use App\Enums\MarcheStatus;
use App\Filament\Resources\Marches\Pages\CreateMarche;
use App\Filament\Resources\Marches\Pages\EditMarche;
use App\Filament\Resources\Marches\Pages\ListMarches;
use App\Filament\Resources\Marches\Pages\ViewMarche;
use App\Filament\Resources\Marches\Schemas\MarcheForm;
use App\Filament\Resources\Marches\Schemas\MarcheInfolist;
use App\Filament\Resources\Marches\Tables\MarchesTable;
use App\Models\Marche;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MarcheResource extends Resource
{
    protected static ?string $model = Marche::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-document-currency-dollar';

    protected static string|null|\UnitEnum $navigationGroup = 'Marchés Publics';

    protected static ?string $navigationLabel = 'Marchés';

    protected static ?string $modelLabel = 'Marché';

    protected static ?string $pluralModelLabel = 'Marchés';

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return MarcheForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return MarcheInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MarchesTable::configure($table);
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
            'index' => ListMarches::route('/'),
            'create' => CreateMarche::route('/create'),
            'view' => ViewMarche::route('/{record}'),
            'edit' => EditMarche::route('/{record}/edit'),
        ];
    }

    public static function getRecordRouteBindingEloquentQuery(): Builder
    {
        return parent::getRecordRouteBindingEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
            ]);
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', MarcheStatus::OPEN)
            ->where('date_limite', '>=', now())
            ->count() ?: null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }
}
