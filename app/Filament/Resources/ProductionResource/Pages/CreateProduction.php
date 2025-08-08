<?php

namespace App\Filament\Resources\ProductionResource\Pages;

use App\Filament\Resources\ProductionResource;
use App\Models\Product;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateProduction extends CreateRecord
{
    protected static string $resource = ProductionResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function afterCreate(): void
    {
        $production = $this->record;

        $rawMaterial = $production->incoming->rawMaterial;
        if ($rawMaterial) {
            $rawMaterial->decrement('current_stock', $production->quantity_used);
        }

        Product::create([
            'production_id' => $production->id,
            'product_name' => "Produk dari " . $production->coating_type,
            'quantity' => $production->quantity_output,
            'unit' => 'kg',
            'current_stock' => $production->quantity_output,
        ]);
    }

    protected function beforeCreate(): void
    {
        $incoming = \App\Models\Incoming::find($this->data['incoming_id']);
        $qtyUsed = $this->data['quantity_used'];
        $rawMaterial = $incoming?->rawMaterial;

        if ($rawMaterial && $rawMaterial->current_stock < $qtyUsed) {
            Notification::make()
                ->title("Gagal Produksi")
                ->body("Stok bahan baku '{$rawMaterial->name}' tidak mencukupi! (tersedia {$rawMaterial->current_stock}, diminta {$qtyUsed})")
                ->danger()
                ->send();

            $this->halt(); // menghentikan pembuatan record
        }

        // Kalau stok cukup, lanjut kurangi stok
        $rawMaterial->decrement('current_stock', $qtyUsed);
    }
}
