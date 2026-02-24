<?php

namespace App\Filament\Resources\Personels;

use App\Filament\Resources\Personels\Pages\CreatePersonel;
use App\Filament\Resources\Personels\Pages\EditPersonel;
use App\Filament\Resources\Personels\Pages\ListPersonels;
use App\Filament\Resources\Personels\Pages\ViewPersonel;
use App\Filament\Resources\Personels\Schemas\PersonelForm;
use App\Filament\Resources\Personels\Schemas\PersonelInfolist;
use App\Filament\Resources\Personels\Tables\PersonelsTable;
use App\Models\Personel;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class PersonelResource extends Resource
{
    protected static ?string $model = Personel::class;
    protected static ?string $pluralModelLabel = 'Personel';
    protected static ?int $navigationSort = 1;
    protected static string|UnitEnum|null $navigationGroup = 'User Management';
    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-user-group';
    protected static string|BackedEnum|null $activeNavigationIcon = 'heroicon-s-user-group';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return PersonelForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return PersonelInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return PersonelsTable::configure($table);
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
            'index' => ListPersonels::route('/'),
            'create' => CreatePersonel::route('/create'),
            'view' => ViewPersonel::route('/{record}'),
            'edit' => EditPersonel::route('/{record}/edit'),
        ];
    }
}
