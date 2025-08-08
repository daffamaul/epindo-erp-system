<?php

namespace App\Filament\Resources\IncomingResource\Pages;

use App\Filament\Resources\IncomingResource;
use App\Models\RawMaterial;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateIncoming extends CreateRecord
{
    protected static string $resource = IncomingResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }

    protected function afterCreate(): void
    {
        /** @var \App\Models\Incoming $incoming */
        $incoming = $this->record;

        $raw = RawMaterial::find($incoming->raw_material_id);
        if ($raw) {
            $raw->increment('current_stock', $incoming->quantity);
        }
    }
}
