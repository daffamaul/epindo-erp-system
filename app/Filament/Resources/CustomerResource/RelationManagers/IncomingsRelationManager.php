<?php

namespace App\Filament\Resources\CustomerResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class IncomingsRelationManager extends RelationManager
{
    protected static string $relationship = 'incomings';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('raw_material_id')
                    ->relationship('rawMaterial', 'name')
                    ->label('Bahan Baku')
                    ->required(),

                Forms\Components\TextInput::make('quantity')->numeric()->required(),
                Forms\Components\DatePicker::make('arrival_date')->required(),
                Forms\Components\TextInput::make('batch_number'),
                Forms\Components\TextInput::make('coating_type_requested'),
                Forms\Components\Textarea::make('notes'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('raw_material_id')
            ->columns([
                Tables\Columns\TextColumn::make('rawMaterial.name')->label('Bahan Baku'),
                Tables\Columns\TextColumn::make('quantity'),
                Tables\Columns\TextColumn::make('arrival_date')->date(),
                Tables\Columns\TextColumn::make('batch_number'),
                Tables\Columns\TextColumn::make('coating_type_requested'),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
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
}
