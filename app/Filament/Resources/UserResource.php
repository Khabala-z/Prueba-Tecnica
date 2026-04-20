<?php 

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use Filament\Actions;
use Filament\Forms\Components as Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components as Schemas;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-users';
    
    protected static ?string $navigationLabel = 'Usuarios';
    
    protected static ?string $modelLabel = 'Usuario';
    
    protected static ?string $pluralModelLabel = 'Usuarios';

    public static function form(Schema $schema): Schema
        {
            // Esta función define cómo se ve el formulario de Crear y Editar
            return $schema
                ->columns(1)
                ->schema([
                    Schemas\Section::make('Detalles del Usuario')
                        ->description('Complete los datos para registrar o actualizar al usuario.')
                        ->icon('heroicon-m-identification')
                        ->schema([

                            Forms\TextInput::make('name')
                                ->label('Nombre Completo')
                                ->placeholder('Ej: Juan Pérez')
                                ->prefixIcon('heroicon-m-user')
                                ->required()
                                // Aquí pusimos la validación manual para que no aceptara números ni signos
                                ->rules([
                                    fn (): \Closure => function (string $attribute, $value, \Closure $fail) {
                                        if (! preg_match('/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/u', $value)) {
                                            $fail('El nombre completo solo puede contener letras y espacios.');
                                        }
                                    },
                                ])
                                ->maxLength(50),

                            Forms\TextInput::make('email')
                                ->label('Correo Electrónico')
                                ->placeholder('usuario@ejemplo.com')
                                ->prefixIcon('heroicon-m-envelope')
                                ->email()
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->maxLength(100),

                            Forms\Select::make('role')
                                ->label('Rol')
                                ->prefixIcon('heroicon-m-shield-check')
                                ->options([
                                    'admin' => 'Administrador',
                                    'user' => 'Usuario',
                                ])
                                ->required()
                                ->native(false),

                            Forms\TextInput::make('password')
                                ->label('Contraseña')
                                ->placeholder('Mínimo 8 caracteres')
                                ->prefixIcon('heroicon-m-lock-closed')
                                ->password()
                                ->helperText('Use letras y números para mayor seguridad.')
                                // Importante: Esto encripta la contraseña antes de guardarla en la BD
                                ->dehydrateStateUsing(fn ($state) => \Illuminate\Support\Facades\Hash::make($state))
                                ->dehydrated(fn ($state) => filled($state))
                                // Solo pedimos contraseña obligatoria cuando estamos creando, no al editar
                                ->required(fn (string $context): bool => $context === 'create')
                                ->revealable()
                                ->maxLength(50),

                        ])
                        ->columns(2),
                ]);
        }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->label('Nombre')
                    ->searchable(),

                Tables\Columns\TextColumn::make('email')
                    ->label('Correo Electrónico')
                    ->searchable(),

                Tables\Columns\TextColumn::make('role')
                    ->label('Rol')
                    ->badge()
                    ->alignment(\Filament\Support\Enums\Alignment::Start)
                    ->extraHeaderAttributes(['class' => 'text-left'])
                    ->extraAttributes(['class' => 'justify-start'])
                    ->color(fn (string $state): string => match ($state) {
                        'admin' => 'danger',
                        'user' => 'success',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'admin' => 'Administrador',
                        'user' => 'Usuario Normal',
                    }),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Fecha de Registro')
                    ->dateTime('d/m/Y H:i'),
            ])
            // Aquí configuramos los filtros que salen en la esquina superior derecha
            ->filters([
                Tables\Filters\SelectFilter::make('role')
                    ->label('Filtrar por Rol')
                    ->options([
                        'admin' => 'Administrador',
                        'user' => 'Usuario Normal',
                    ]),

                // Este es el filtro personalizado de ordenación que hicimos
                Tables\Filters\Filter::make('sorting')
                    ->label('Ordenación')
                    ->form([
                        Forms\Select::make('orderBy')
                            ->label('Ordenar por')
                            ->options([
                                'recent' => 'Más Recientes (Por Defecto)',
                                'name' => 'Nombre (A-Z)',
                                'oldest' => 'Antigüedad (Más antiguos)',
                            ])
                            ->default('recent')
                            ->selectablePlaceholder(false)
                            ->live(),

                        Forms\Select::make('perPage')
                            ->label('Usuarios por página')
                            ->options([
                                10 => '10 registros',
                                25 => '25 registros',
                                50 => '50 registros',
                            ])
                            ->live()
                            ->afterStateUpdated(fn ($state, $livewire) => $livewire->tableRecordsPerPage = $state),
                    ])
                    ->query(fn (Builder $query) => $query)
                    ->baseQuery(function (Builder $query, array $data): Builder {
                        $order = $data['orderBy'] ?? 'recent';

                        if ($order === 'name') {
                            return $query->reorder()->orderBy('name', 'asc');
                        } elseif ($order === 'oldest') {
                            return $query->reorder()->orderBy('created_at', 'asc');
                        } else {
                            return $query->reorder()->orderBy('created_at', 'desc');
                        }
                    }),
            ])
            ->actions([
                Actions\EditAction::make()
                    ->iconButton()
                    ->tooltip('Editar'),

                Actions\DeleteAction::make()
                    ->iconButton()
                    ->tooltip('Eliminar'),
            ])
            ->bulkActions([
                Actions\BulkAction::make('selectAll')
                    ->label('Seleccionar todo')
                    ->icon('heroicon-o-check-circle')
                    ->color('info')
                    ->action(fn ($livewire) => $livewire->dispatch('selectAllTableRecords')),

                Actions\BulkAction::make('deselectAll')
                    ->label('Deseleccionar todo')
                    ->icon('heroicon-o-x-circle')
                    ->color('gray')
                    ->action(fn ($livewire) => $livewire->dispatch('deselectAllTableRecords')),

                Actions\DeleteBulkAction::make()
                    ->label('Eliminar todo')
                    ->icon('heroicon-o-trash')
                    ->color('danger'),
            ])
            ->paginationPageOptions([10, 25, 50]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}