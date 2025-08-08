<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductionResource\Pages;
use App\Filament\Resources\ProductionResource\RelationManagers;
use App\Filament\Resources\ProductionResource\RelationManagers\ProductRelationManager;
use App\Models\Production;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductionResource extends Resource
{
    protected static ?string $model = Production::class;
    protected static ?string $navigationGroup = 'Produksi';
    protected static ?string $navigationIcon = 'heroicon-o-cog';
    protected static ?string $navigationLabel = 'Proses Produksi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('incoming_id')
                    ->relationship('incoming', 'batch_number')
                    ->label('Batch Incoming')
                    ->searchable()
                    ->preload()
                    ->required(),

                Forms\Components\Select::make('operator_id')
                    ->relationship('operator', 'name')
                    ->label('Operator Produksi')
                    ->searchable()
                    ->preload()
                    ->required(),

                Forms\Components\TextInput::make('coating_type')
                    ->label('Tipe Pelapisan (Coating)')
                    ->required(),
                Forms\Components\Select::make('method')
                    ->label('Metode Pelapisan')
                    ->options([
                        'Rack' => 'Rack',
                        'Barrel' => 'Barrel',
                        'Basket' => 'Basket',
                    ])
                    ->required(),

                Forms\Components\DatePicker::make('start_date')
                    ->label('Mulai Pengerjaan')
                    ->required(),
                Forms\Components\DatePicker::make('end_date')
                    ->label('Akhir Pengerjaan')
                    ->required(),

                Forms\Components\TextInput::make('quantity_used')
                    ->label('Jumlah bahan baku')
                    ->numeric()->required(),
                Forms\Components\TextInput::make('quantity_output')
                    ->label('Jumlah bahan jadi')
                    ->numeric()->required(),

                Forms\Components\Select::make('status')
                    ->options([
                        'done' => 'Selesai',
                        'rework' => 'Pengerjaan ulang',
                    ])
                    ->required(),

                Forms\Components\Textarea::make('notes')->label('Catatan'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('incoming.batch_number')->label('Batch'),
                Tables\Columns\TextColumn::make('operator.name')->label('Operator'),
                Tables\Columns\TextColumn::make('coating_type'),
                Tables\Columns\TextColumn::make('method'),
                Tables\Columns\TextColumn::make('start_date')->date(),
                Tables\Columns\TextColumn::make('end_date')->date(),
                Tables\Columns\TextColumn::make('quantity_used'),
                Tables\Columns\TextColumn::make('quantity_output'),
                Tables\Columns\TextColumn::make('status'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ProductRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductions::route('/'),
            'create' => Pages\CreateProduction::route('/create'),
            'edit' => Pages\EditProduction::route('/{record}/edit'),
        ];
    }
}
