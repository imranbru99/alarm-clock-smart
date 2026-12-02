<?php

namespace App\Filament\Desk;

use App\Filament\Desk\WakeAlarmResource\Pages;
use App\Models\WakeAlarm;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class WakeAlarmResource extends Resource
{
    protected static ?string $model = WakeAlarm::class;

    protected static ?string $navigationIcon = 'heroicon-o-bell';

    protected static ?string $navigationLabel = 'Alarms';

    protected static ?string $modelLabel = 'Alarm Clock Smart';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('label')->label('Label')->required()->maxLength(180),
                Forms\Components\TextInput::make('time_hm')->label('Time')->required()->maxLength(180),
                Forms\Components\TextInput::make('days')->label('Days')->required()->maxLength(180),
                Forms\Components\Toggle::make('armed')->label('Armed'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('label')->label('Label')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('time_hm')->label('Time')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('days')->label('Days')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('armed')->label('Armed')->boolean(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
