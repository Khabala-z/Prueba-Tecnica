<?php

namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class UserStatsWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    // Esta función es la que genera las "tarjetas" o KPI que ves en el Dashboard
    protected function getStats(): array
    {
        return [
            // Contamos todos los usuarios de la tabla
            Stat::make('Total Usuarios', User::count())
                ->description('Usuarios registrados en el sistema')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
            
            // Filtramos los que se crearon hoy usando Carbon::today()
            Stat::make('Usuarios Nuevos Hoy', User::whereDate('created_at', Carbon::today())->count())
                ->description('Usuarios registrados el día de hoy')
                ->descriptionIcon('heroicon-m-user-plus')
                ->color('info'),

            // Contamos según la columna "role" para ver cuántos admin hay
            Stat::make('Administradores', User::where('role', 'admin')->count())
                ->description('Usuarios con privilegios de gestión')
                ->descriptionIcon('heroicon-m-shield-check')
                ->color('danger'),

            Stat::make('Usuarios Normales', User::where('role', 'user')->count())
                ->description('Usuarios con acceso limitado')
                ->descriptionIcon('heroicon-m-user')
                ->color('warning'),
        ];
    }
}
