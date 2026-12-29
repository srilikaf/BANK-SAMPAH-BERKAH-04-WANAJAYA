<?php

namespace App\Filament\Resources\TransaksiPenarikanResource\Pages;

use App\Filament\Resources\TransaksiPenarikanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTransaksiPenarikan extends EditRecord
{
    protected static string $resource = TransaksiPenarikanResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
