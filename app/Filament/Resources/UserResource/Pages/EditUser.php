<?php

namespace App\Filament\Resources\UserResource\Pages;

use App\Filament\Resources\UserResource;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Enums\Alignment;
use Filament\Support\Enums\Width;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    public function getMaxContentWidth(): Width|string|null
    {
        return Width::FourExtraLarge;
    }

    public function getFormActionsAlignment(): string|Alignment
    {
        return Alignment::End;
    }

    // Esta función controla los botones que salen arriba en la página de edición
    protected function getHeaderActions(): array
    {
        return [
            // Lo dejamos vacío para que NO aparezca el botón de "Eliminar" aquí dentro
        ];
    }
}