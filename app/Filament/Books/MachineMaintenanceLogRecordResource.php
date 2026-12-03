<?php

namespace App\Filament\Books;

use App\Filament\Books\MachineMaintenanceLogRecordResource\Pages;
use App\Models\MachineMaintenanceLogRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MachineMaintenanceLogRecordResource extends Resource
{
    protected static ?string $model = MachineMaintenanceLogRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Machine Maintenance Log';

    protected static ?string $modelLabel = 'Machine Maintenance Log';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('asset_code')->label('Asset')->required()->maxLength(180),
                Forms\Components\TextInput::make('fault_title')->label('Fault')->required()->maxLength(180),
                Forms\Components\DatePicker::make('reported_on')->label('Reported'),
                Forms\Components\TextInput::make('batch_code')->label('Batch')->required()->maxLength(180),
                Forms\Components\Toggle::make('released')->label('Released'),
                Forms\Components\TextInput::make('handler_name')->label('Handler')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('asset_code')->label('Asset')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('fault_title')->label('Fault')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('reported_on')->label('Reported')->date()->sortable(),
                Tables\Columns\TextColumn::make('batch_code')->label('Batch')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('released')->label('Released')->boolean(),
                Tables\Columns\TextColumn::make('handler_name')->label('Handler')->searchable()->sortable(),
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
