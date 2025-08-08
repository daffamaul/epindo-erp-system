<?php

namespace App\Filament\Resources\ProductionResource\Pages;

use App\Filament\Resources\ProductionResource;
use App\Models\Incoming;
use App\Models\Product;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditProduction extends EditRecord
{
    protected static string $resource = ProductionResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function beforeSave(): void
    {
        $production = $this->record;

        // Ambil data sebelum diedit
        $original = $production->getOriginal();

        // Rollback bahan baku lama
        $originalIncoming = Incoming::find($original['incoming_id']);
        if ($originalIncoming && $originalIncoming->rawMaterial) {
            $originalIncoming->rawMaterial->increment('current_stock', $original['quantity_used']);
        }

        // Rollback stok produk lama
        $product = Product::where('production_id', $production->id)->first();
        if ($product) {
            $product->decrement('current_stock', $original['quantity_output']);
        }
    }

    protected function afterSave(): void
    {
        $production = $this->record;

        // Update bahan baku baru
        $rawMaterial = $production->incoming->rawMaterial;
        if ($rawMaterial) {
            $rawMaterial->decrement('current_stock', $production->quantity_used);
        }

        // Update / create ulang produk
        $product = Product::updateOrCreate(
            ['production_id' => $production->id],
            [
                'product_name' => "Produk dari " . $production->coating_type,
                'quantity' => $production->quantity_output,
                'unit' => 'kg',
                'current_stock' => $production->quantity_output,
            ]
        );
    }
}
