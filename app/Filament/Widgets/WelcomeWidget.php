<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;

class WelcomeWidget extends Widget
{
    // Este widget carga una vista personalizada que está en resources/views
    protected string $view = 'filament.widgets.welcome-widget';

    // El orden de aparición (1 significa que sale de primero)
    protected static ?int $sort = 1;

    // Con esto hacemos que ocupe todo el ancho de la pantalla
    protected int | string | array $columnSpan = 'full';
}
