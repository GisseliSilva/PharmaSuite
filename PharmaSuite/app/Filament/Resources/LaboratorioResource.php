<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LaboratorioResource\Pages;
use App\Models\Laboratorio;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class LaboratorioResource extends Resource
{
    protected static ?string $model = Laboratorio::class;

    protected static ?string $navigationIcon = 'heroicon-o-beaker';

    protected static ?string $navigationLabel = 'Laboratório';

    protected static ?string $modelLabel = 'Laboratório';

    protected static ?string $pluralModelLabel = 'Laboratórios';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make('Produto')
                    ->schema([
                        Forms\Components\Select::make('produto_id')
                            ->label('Medicamento')
                            ->relationship('medicamento', 'nome')
                            ->searchable()
                            ->preload()
                            ->required(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Especificidades do Produto')
                    ->schema([

                        Forms\Components\Select::make('periculosidade')
                            ->label('Nível de Periculosidade')
                            ->options([
                                'baixa' => 'Baixa',
                                'media' => 'Média',
                                'alta' => 'Alta',
                            ])
                            ->required(),

                        Forms\Components\TextInput::make('temperatura_conservacao')
                            ->label('Temperatura de Conservação (°C)')
                            ->numeric()
                            ->placeholder('Ex: 4')
                            ->suffix('°C'),

                        Forms\Components\TextInput::make('volume_restante')
                            ->label('Volume Restante no Frasco')
                            ->numeric()
                            ->minValue(0)
                            ->placeholder('Ex: 250')
                            ->suffix('mL'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('medicamento.nome')
                    ->label('Produto')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('periculosidade')
                    ->label('Periculosidade')
                    ->badge()
                    ->color(fn ($state) => match ($state) {
                        'baixa' => 'success',
                        'media' => 'warning',
                        'alta' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('temperatura_conservacao')
                    ->label('Temp. (°C)')
                    ->suffix(' °C')
                    ->sortable(),

                Tables\Columns\TextColumn::make('volume_restante')
                    ->label('Volume Restante')
                    ->suffix(' mL')
                    ->sortable(),

                Tables\Columns\IconColumn::make('controlado')
                    ->label('Controlado')
                    ->boolean(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLaboratorios::route('/'),
            'create' => Pages\CreateLaboratorio::route('/create'),
            'edit' => Pages\EditLaboratorio::route('/{record}/edit'),
        ];
    }
}