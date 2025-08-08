<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use App\Filament\Resources\InvoiceResource;
use App\Models\Product;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInvoice extends EditRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected array $oldItems = [];

    protected function beforeFill(): void
    {
        $this->oldItems = $this->record->invoiceItems->toArray();
    }

    protected function afterSave(): void
    {
        foreach ($this->oldItems as $oldItem) {
            $product = Product::find($oldItem['product_id']);
            if ($product) {
                $product->increment('current_stock', $oldItem['quantity']);
            }
        }

        foreach ($this->record->invoiceItems as $newItem) {
            $product = Product::find($newItem->product_id);
            if ($product) {
                $product->decrement('current_stock', $newItem->quantity);
            }
        }
    }
}
