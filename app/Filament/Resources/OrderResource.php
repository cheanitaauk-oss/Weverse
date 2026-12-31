<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('user_id')
                ->relationship('user', 'name')
                ->required()
                ->searchable()
                ->preload(),

            Forms\Components\TextInput::make('order_number')
                ->required()
                ->unique(Order::class, 'order_number', ignoreRecord: true)
                ->default(fn() => 'ORD-' . strtoupper(Str::random(8))),

            Forms\Components\TextInput::make('subtotal')
                ->numeric()
                ->prefix('$')
                ->nullable(),

            Forms\Components\TextInput::make('shipping_fee')
                ->numeric()
                ->prefix('$')
                ->nullable(),

            Forms\Components\TextInput::make('total_amount')
                ->numeric()
                ->prefix('$')
                ->nullable(),

            Forms\Components\Select::make('status')
                ->options([
                    'pending'    => 'Pending',
                    'processing' => 'Processing',
                    'shipped'    => 'Shipped',
                    'delivered'  => 'Delivered',
                    'cancelled'  => 'Cancelled',
                ])
                ->default('pending')
                ->required(),

            Forms\Components\Select::make('payment_status')
                ->options([
                    'unpaid' => 'Unpaid',
                    'paid'   => 'Paid',
                    'refunded' => 'Refunded',
                ])
                ->default('unpaid')
                ->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('order_number')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('user.full_name')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('total_amount')->money('usd')->sortable(),
            Tables\Columns\TextColumn::make('status')
                ->colors([
                    'warning' => 'pending',
                    'primary' => 'processing',
                    'info'    => 'shipped',
                    'success' => 'delivered',
                    'danger'  => 'cancelled',
                ]),
            Tables\Columns\TextColumn::make('payment_status')
                ->colors([
                    'danger'  => 'unpaid',
                    'success' => 'paid',
                    'warning' => 'refunded',
                ]),
            Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
        ])
        ->actions([Tables\Actions\EditAction::make()])
        ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit'   => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
