<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderItemResource\Pages;
use App\Models\OrderItem;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class OrderItemResource extends Resource
{
    protected static ?string $model = OrderItem::class;
    protected static ?string $navigationIcon = 'heroicon-o-list-bullet';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('order_id')
                ->relationship('order', 'order_number')
                ->required()
                ->searchable()
                ->preload(),

            Forms\Components\Select::make('version_id')
                ->relationship('version', 'sku')
                ->required()
                ->searchable()
                ->preload(),

            Forms\Components\TextInput::make('quantity')
                ->numeric()
                ->required()
                ->minValue(1),

            Forms\Components\TextInput::make('price_at_purchase')
                ->numeric()
                ->required()
                ->prefix('$'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('order.order_number')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('version.sku')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('quantity')->sortable(),
            Tables\Columns\TextColumn::make('price_at_purchase')->money('usd')->sortable(),
        ])
        ->actions([Tables\Actions\EditAction::make()])
        ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListOrderItems::route('/'),
            'create' => Pages\CreateOrderItem::route('/create'),
            'edit'   => Pages\EditOrderItem::route('/{record}/edit'),
        ];
    }
}
