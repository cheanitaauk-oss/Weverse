<?php

namespace App\Filament\Resources\AlbumVersionResource\Pages;

use App\Filament\Resources\AlbumVersionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAlbumVersions extends ListRecords
{
    protected static string $resource = AlbumVersionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
