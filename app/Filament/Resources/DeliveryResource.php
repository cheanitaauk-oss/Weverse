<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DeliveryResource\Pages;
use App\Models\Delivery;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DeliveryResource extends Resource
{
    protected static ?string $model = Delivery::class;
    protected static ?string $navigationIcon = 'heroicon-o-truck';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('order_id')
                ->relationship('order', 'order_number')
                ->required()
                ->searchable()
                ->preload(),

            Forms\Components\TextInput::make('courier_name')
                ->nullable(),

            Forms\Components\TextInput::make('tracking_number')
                ->nullable(),

            Forms\Components\Select::make('status')
                ->options([
                    'preparing'   => 'Preparing',
                    'shipped'     => 'Shipped',
                    'in_transit'  => 'In Transit',
                    'delivered'   => 'Delivered',
                ])
                ->nullable(),

            Forms\Components\DatePicker::make('estimated_delivery')
                ->nullable(),

            Forms\Components\DatePicker::make('actual_delivery')
                ->nullable(),

            Forms\Components\Textarea::make('customer_note')
                ->nullable(),

            Forms\Components\DateTimePicker::make('shipped_at')
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('order.order_number')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('courier_name')->placeholder('N/A'),
            Tables\Columns\TextColumn::make('tracking_number')->placeholder('N/A'),
            Tables\Columns\TextColumn::make('status')
                ->colors([
                    'warning' => 'preparing',
                    'primary' => 'shipped',
                    'info'    => 'in_transit',
                    'success' => 'delivered',
                ]),
            Tables\Columns\TextColumn::make('estimated_delivery')->date()->placeholder('N/A'),
            Tables\Columns\TextColumn::make('actual_delivery')->date()->placeholder('N/A'),
        ])
        ->actions([Tables\Actions\EditAction::make()])
        ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListDeliveries::route('/'),
            'create' => Pages\CreateDelivery::route('/create'),
            'edit'   => Pages\EditDelivery::route('/{record}/edit'),
        ];
    }
}
