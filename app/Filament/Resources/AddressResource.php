<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AddressResource\Pages;
use App\Models\Address;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AddressResource extends Resource
{
    protected static ?string $model = Address::class;
    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('user_id')
                ->relationship('user', 'name')
                ->required()
                ->searchable()
                ->preload(),

            Forms\Components\Select::make('type')
                ->options([
                    'shipping' => 'Shipping',
                    'billing'  => 'Billing',
                ])
                ->required(),

            Forms\Components\TextInput::make('receiver_name')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('phone_number')
                ->required()
                ->maxLength(20),

            Forms\Components\Textarea::make('address_line1')
                ->required(),

            Forms\Components\TextInput::make('city')
                ->required()
                ->maxLength(255),

            Forms\Components\TextInput::make('country_code')
                ->required()
                ->maxLength(2)
                ->placeholder('e.g. KH, US, GB'),

            Forms\Components\Toggle::make('is_default')
                ->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('user.full_name')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('type')->sortable(),
            Tables\Columns\TextColumn::make('receiver_name')->sortable(),
            Tables\Columns\TextColumn::make('phone_number'),
            Tables\Columns\TextColumn::make('city')->sortable(),
            Tables\Columns\TextColumn::make('country_code')->sortable(),
            Tables\Columns\IconColumn::make('is_default')->boolean(),
        ])
        ->actions([Tables\Actions\EditAction::make()])
        ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListAddresses::route('/'),
            'create' => Pages\CreateAddress::route('/create'),
            'edit'   => Pages\EditAddress::route('/{record}/edit'),
        ];
    }
}
