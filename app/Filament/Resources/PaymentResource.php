<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentResource\Pages;
use App\Models\Payment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;
    protected static ?string $navigationIcon = 'heroicon-o-credit-card';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('order_id')
                ->relationship('order', 'order_number')
                ->required()
                ->searchable()
                ->preload(),

            Forms\Components\Select::make('payment_method')
                ->options([
                    'credit_card' => 'Credit Card',
                    'paypal'      => 'PayPal',
                    'bank_transfer' => 'Bank Transfer',
                    'cash'        => 'Cash',
                ])
                ->nullable(),

            Forms\Components\TextInput::make('transaction_id')
                ->unique(Payment::class, 'transaction_id', ignoreRecord: true)
                ->nullable(),

            Forms\Components\Select::make('status')
                ->options([
                    'pending'   => 'Pending',
                    'completed' => 'Completed',
                    'failed'    => 'Failed',
                    'refunded'  => 'Refunded',
                ])
                ->nullable(),

            Forms\Components\TextInput::make('amount')
                ->numeric()
                ->prefix('$')
                ->nullable(),

            Forms\Components\DateTimePicker::make('payment_date')
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('order.order_number')->sortable()->searchable(),
            Tables\Columns\TextColumn::make('payment_method')->placeholder('N/A'),
            Tables\Columns\TextColumn::make('transaction_id')->placeholder('N/A'),
            Tables\Columns\TextColumn::make('amount')->money('usd')->sortable(),
            Tables\Columns\TextColumn::make('status')
                ->colors([
                    'warning' => 'pending',
                    'success' => 'completed',
                    'danger'  => 'failed',
                    'info'    => 'refunded',
                ]),
            Tables\Columns\TextColumn::make('payment_date')->dateTime()->sortable(),
        ])
        ->actions([Tables\Actions\EditAction::make()])
        ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPayments::route('/'),
            'create' => Pages\CreatePayment::route('/create'),
            'edit'   => Pages\EditPayment::route('/{record}/edit'),
        ];
    }
}
