<?php

namespace App\Filament\Resources;

use App\Filament\Resources\IncomingResource\Pages;
use App\Filament\Resources\IncomingResource\RelationManagers;
use App\Models\Incoming;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Str;

class IncomingResource extends Resource
{
    protected static ?string $model = Incoming::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?string $navigationGroup = 'Manajemen Bahan Baku';
    protected static ?string $navigationLabel = 'Kedatangan Barang';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('customer_id')
                    ->relationship('customer', 'name')
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        Forms\Components\TextInput::make('name')->required(),
                        Forms\Components\TextInput::make('industry_type')->label('Jenis Industri')->required(),
                        Forms\Components\TextInput::make('contact_person')->label('PIC')->required(),
                        Forms\Components\TextInput::make('phone')->tel()->required(),
                        Forms\Components\TextInput::make('email')->email()->required(),
                        Forms\Components\Textarea::make('address')->label('Alamat')->required(),
                    ])
                    ->label('Customer')
                    ->required(),

                Forms\Components\Select::make('raw_material_id')
                    ->relationship('rawMaterial', 'name')
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        Forms\Components\TextInput::make('name')
                            ->label('Nama Bahan Baku')
                            ->required()
                            ->maxLength(255),

                        Forms\Components\TextInput::make('unit')
                            ->label('Satuan (kg, pcs, dll)')
                            ->required()
                            ->maxLength(50),

                        Forms\Components\Textarea::make('description')
                            ->label('Deskripsi')
                            ->maxLength(500),

                        Forms\Components\TextInput::make('current_stock')
                            ->label('Stok Saat Ini')
                            ->numeric()
                            ->default(0),
                    ])
                    ->label('Bahan Baku')
                    ->required(),

                Forms\Components\TextInput::make('quantity')
                    ->numeric()
                    ->label('Jumlah')
                    ->required(),

                Forms\Components\DatePicker::make('arrival_date')
                    ->label('Tanggal Masuk')
                    ->required(),

                Forms\Components\TextInput::make('batch_number')
                    ->label('Nomor Batch')
                    ->maxLength(50)
                    ->readOnly()
                    ->default(fn() => 'BAT-' . strtoupper(Str::random(6)))
                    ->disabled()        // supaya user tidak bisa edit
                    ->dehydrated(),

                Forms\Components\TextInput::make('coating_type_requested')
                    ->label('Jenis Pelapisan'),

                Forms\Components\Textarea::make('notes')
                    ->label('Catatan'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('rawMaterial.name')->label('Bahan Baku'),
                Tables\Columns\TextColumn::make('customer.name')->label('Customer'),
                Tables\Columns\TextColumn::make('quantity')->label('Jumlah'),
                Tables\Columns\TextColumn::make('arrival_date')->label('Tanggal Masuk')->date(),
                Tables\Columns\TextColumn::make('batch_number')->label('Batch'),
                Tables\Columns\TextColumn::make('coating_type_requested')->label('Pelapisan'),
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
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListIncomings::route('/'),
            'create' => Pages\CreateIncoming::route('/create'),
            'edit' => Pages\EditIncoming::route('/{record}/edit'),
        ];
    }
}
