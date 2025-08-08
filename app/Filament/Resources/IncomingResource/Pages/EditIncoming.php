<?php

namespace App\Filament\Resources\IncomingResource\Pages;

use App\Filament\Resources\IncomingResource;
use App\Models\RawMaterial;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditIncoming extends EditRecord
{
    protected static string $resource = IncomingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function beforeSave(): void
    {
        $incoming = $this->record;

        // Ambil data lama (sebelum diubah)
        $originalQuantity = $incoming->getOriginal('quantity');
        $originalMaterialId = $incoming->getOriginal('raw_material_id');

        // Rollback stok lama
        $oldMaterial = RawMaterial::find($originalMaterialId);
        if ($oldMaterial) {
            $oldMaterial->decrement('current_stock', $originalQuantity);
        }
    }

    protected function afterSave(): void
    {
        $incoming = $this->record;

        $raw = RawMaterial::find($incoming->raw_material_id);
        if ($raw) {
            $raw->increment('current_stock', $incoming->quantity);
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
