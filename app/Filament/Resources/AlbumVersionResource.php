<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AlbumVersionResource\Pages;
use App\Models\AlbumVersion;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AlbumVersionResource extends Resource
{
    protected static ?string $model = AlbumVersion::class;
    protected static ?string $navigationIcon = 'heroicon-o-square-3-stack-3d';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('album_id')
                ->relationship('album', 'title')
                ->required()
                ->searchable()
                ->preload(),

            Forms\Components\TextInput::make('version_name')
                ->maxLength(255)
                ->nullable(),

            Forms\Components\TextInput::make('sku')
                ->required()
                ->unique(AlbumVersion::class, 'sku', ignoreRecord: true)
                ->maxLength(255),

            Forms\Components\TextInput::make('price')
                ->required()
                ->numeric()
                ->prefix('$'),

            Forms\Components\TextInput::make('stock_quantity')
                ->numeric()
                ->default(0),

            Forms\Components\TextInput::make('weight_grams')
                ->numeric()
                ->nullable(),

            Forms\Components\Toggle::make('is_active')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('album.title')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('version_name'),
            Tables\Columns\TextColumn::make('sku'),
            Tables\Columns\TextColumn::make('price')->money('usd')->sortable(),
            Tables\Columns\TextColumn::make('stock_quantity')->sortable(),
            Tables\Columns\IconColumn::make('is_active')->boolean(),
        ])
        ->actions([Tables\Actions\EditAction::make()])
        ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListAlbumVersions::route('/'),
            'create' => Pages\CreateAlbumVersion::route('/create'),
            'edit'   => Pages\EditAlbumVersion::route('/{record}/edit'),
        ];
    }
}
