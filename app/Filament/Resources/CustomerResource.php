<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerResource\Pages;
use App\Models\Customer;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-circle';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('user_id')
                ->relationship('user', 'name')
                ->required()
                ->searchable()
                ->preload(),

            Forms\Components\DatePicker::make('date_of_birth')
                ->nullable(),

            Forms\Components\TextInput::make('phone_number')
                ->nullable()
                ->maxLength(20),

            Forms\Components\TextInput::make('total_spent')
                ->numeric()
                ->default(0)
                ->prefix('$'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('user.full_name')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('phone_number')->placeholder('N/A'),
            Tables\Columns\TextColumn::make('date_of_birth')->date()->placeholder('N/A'),
            Tables\Columns\TextColumn::make('total_spent')->money('usd')->sortable(),
            Tables\Columns\TextColumn::make('last_login_at')->dateTime()->placeholder('Never'),
        ])
        ->actions([Tables\Actions\EditAction::make()])
        ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListCustomers::route('/'),
            'create' => Pages\CreateCustomer::route('/create'),
            'edit'   => Pages\EditCustomer::route('/{record}/edit'),
        ];
    }
}
