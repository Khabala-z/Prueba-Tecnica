<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\Width; 

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    // Definimos el ancho máximo del formulario para que no se vea tan estirado
    public function getMaxContentWidth(): Width|string|null
    {
        return Width::FourExtraLarge;
    }

    // Alineamos los botones a la derecha para seguir el estándar de diseño
    public function getFormActionsAlignment(): string|Alignment
    {
        return Alignment::End;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}