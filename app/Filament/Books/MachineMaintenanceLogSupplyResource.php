<?php

namespace App\Filament\Books;

use App\Filament\Books\MachineMaintenanceLogSupplyResource\Pages;
use App\Models\MachineMaintenanceLogSupply;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MachineMaintenanceLogSupplyResource extends Resource
{
    protected static ?string $model = MachineMaintenanceLogSupply::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationLabel = 'Suppliers · Machine Maintenance Log';

    protected static ?string $modelLabel = 'Suppliers · Machine Maintenance Log';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('item_name')->label('Item')->required()->maxLength(180),
                Forms\Components\TextInput::make('sku_code')->label('Supplier SKU')->required()->maxLength(180),
                Forms\Components\TextInput::make('pack_qty')->label('Pack quantity')->numeric(),
                Forms\Components\Toggle::make('preferred')->label('Preferred'),
                Forms\Components\Toggle::make('quality_ok')->label('Quality ok'),
                Forms\Components\TextInput::make('tax_number')->label('Tax number')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('item_name')->label('Item')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('sku_code')->label('Supplier SKU')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('pack_qty')->label('Pack quantity')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('preferred')->label('Preferred')->boolean(),
                Tables\Columns\IconColumn::make('quality_ok')->label('Quality ok')->boolean(),
                Tables\Columns\TextColumn::make('tax_number')->label('Tax number')->searchable()->sortable(),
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
