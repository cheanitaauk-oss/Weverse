<?php

namespace App\Filament\Resources\AlbumVersionResource\Pages;

use App\Filament\Resources\AlbumVersionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAlbumVersion extends EditRecord
{
    protected static string $resource = AlbumVersionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
