<?php

namespace App\Filament\Resources\InvoiceResource\Pages;

use App\Filament\Resources\InvoiceResource;
use App\Models\Product;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;

class CreateInvoice extends CreateRecord
{
    protected static string $resource = InvoiceResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function afterCreate(): void
    {
        foreach ($this->record->invoiceItems as $item) {
            $product = Product::find($item->product_id);

            if ($product) {

                if ($product->current_stock < (int) $item->quantity) {
                    Notification::make()
                        ->title('Gagal Membuat Invoice')
                        ->body("Stok produk '{$product->product_name}' tidak mencukupi! (tersedia {$product->current_stock}, diminta {$item->quantity})")
                        ->danger()
                        ->send();

                    // rollback atau hapus invoice
                    $this->record->delete();
                    $this->halt();
                }

                $product->decrement('current_stock', $item->quantity);
            }
        }
    }
}
