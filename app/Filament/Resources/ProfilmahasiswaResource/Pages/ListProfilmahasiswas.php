<?php

namespace App\Filament\Resources\ProfilmahasiswaResource\Pages;

use App\Filament\Resources\ProfilmahasiswaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProfilmahasiswas extends ListRecords
{
    protected static string $resource = ProfilmahasiswaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
