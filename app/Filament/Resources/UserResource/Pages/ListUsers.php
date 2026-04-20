<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Width;

class ListUsers extends ListRecords
{
    protected static string $resource = UserResource::class;

    // Esta clase maneja la pantalla donde se listan todos los usuarios
    protected function getHeaderActions(): array
    {
        return [
            // El botón de Nuevo Usuario que sale arriba a la derecha
            \Filament\Actions\CreateAction::make(),
        ];
    }

    public function getMaxContentWidth(): Width | string | null
    {
        return Width::SixExtraLarge;
    }
}
