<?php

namespace App\Filament\Books;

use App\Filament\Books\InventoryEducationRecordResource\Pages;
use App\Models\InventoryEducationRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InventoryEducationRecordResource extends Resource
{
    protected static ?string $model = InventoryEducationRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Inventory Education';

    protected static ?string $modelLabel = 'Inventory Education';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('sku_code')->label('SKU')->required()->maxLength(180),
                Forms\Components\TextInput::make('bin_code')->label('Bin')->required()->maxLength(180),
                Forms\Components\TextInput::make('reorder_at')->label('Reorder at')->numeric(),
                Forms\Components\DatePicker::make('expiry_on')->label('Expiry'),
                Forms\Components\TextInput::make('reference_code')->label('Reference')->required()->maxLength(180),
                Forms\Components\TextInput::make('location_name')->label('Location')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sku_code')->label('SKU')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('bin_code')->label('Bin')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('reorder_at')->label('Reorder at')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('expiry_on')->label('Expiry')->date()->sortable(),
                Tables\Columns\TextColumn::make('reference_code')->label('Reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('location_name')->label('Location')->searchable()->sortable(),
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
