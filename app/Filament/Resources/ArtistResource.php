<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArtistResource\Pages;
use App\Models\Artist;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
// បន្ថែម Import ទាំងនេះដើម្បីកុំឱ្យលោត Error
use Filament\Forms\Components\Card;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

class ArtistResource extends Resource
{
    protected static ?string $model = Artist::class;

    // ប្តូរ Icon ឱ្យសមជាមួយ Artist (ប្រើ Heroicon)
    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Card::make()
                    ->schema([
                        TextInput::make('name')
                            ->label('Artist Name')
                            ->placeholder('e.g. BTS, NewJeans')
                            ->required()
                            ->maxLength(255),
                        FileUpload::make('image_url')
                            ->label('Artist Image')
                            ->image()
                            ->disk('public')        // ← add this
                            ->directory('artists')
                            ->nullable(),

                    ])

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                // បន្ថែម Columns ក្នុងតារាងដើម្បីមើលឃើញទិន្នន័យ
                ImageColumn::make('image_url')
                    ->label('Photo')
                    ->disk('public')
                    ->circular(), // ធ្វើឱ្យរូបភាពជារង្វង់
                TextColumn::make('name')
                    ->label('Artist Name')
                    ->searchable() // អាច Search រកឈ្មោះបាន
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Joined Date')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(), // បន្ថែមប៊ូតុងលុបសម្រាប់ម្នាក់ៗ
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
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
            'index' => Pages\ListArtists::route('/'),
            'create' => Pages\CreateArtist::route('/create'),
            'edit' => Pages\EditArtist::route('/{record}/edit'),
        ];
    }
}
