<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AlbumImageResource\Pages;
use App\Models\AlbumImage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AlbumImageResource extends Resource
{
    protected static ?string $model = AlbumImage::class;
    protected static ?string $navigationIcon = 'heroicon-o-photo';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('version_id')
                ->relationship('version', 'sku')
                ->required()
                ->searchable()
                ->preload(),

            Forms\Components\FileUpload::make('image_url')
                ->image()
                ->disk('public')
                ->directory('album-images')
                ->required(),

            Forms\Components\TextInput::make('display_order')
                ->numeric()
                ->default(0),

            Forms\Components\Toggle::make('is_thumbnail')
                ->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('version.sku')->sortable(),
            Tables\Columns\ImageColumn::make('image_url')->disk('public'),
            Tables\Columns\TextColumn::make('display_order')->sortable(),
            Tables\Columns\IconColumn::make('is_thumbnail')->boolean(),
        ])
        ->actions([Tables\Actions\EditAction::make()])
        ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListAlbumImages::route('/'),
            'create' => Pages\CreateAlbumImage::route('/create'),
            'edit'   => Pages\EditAlbumImage::route('/{record}/edit'),
        ];
    }
}
