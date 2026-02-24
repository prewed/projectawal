<?php

namespace App\Filament\Resources\Personels\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PersonelForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->required()
                    ->relationship('user', 'name'),
                Select::make('gender')
                    ->options(['female' => 'Female', 'male' => 'Male'])
                    ->required(),
                TextInput::make('phone')
                    ->tel()
                    ->unique(ignoreRecord: true)
                    ->validationMessages(['unique' => 'The Phone Number has already ben registered']),
                Textarea::make('address')
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->required(),
                FileUpload::make('photo')
                    ->label('Photo')
                    ->image()
                    ->directory('personels')
                    ->disk('public')
                    ->imageEditor()
                    ->imageResizeMode('cover')
                    ->imageResizeTargetWidth('300')
                    ->imageResizeTargetHeight('300')
                    ->maxSize(2048)
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->nullable()
                    ->columnSpanFull(),
                DatePicker::make('join_at')
                    ->required(),
            ]);
    }
}
