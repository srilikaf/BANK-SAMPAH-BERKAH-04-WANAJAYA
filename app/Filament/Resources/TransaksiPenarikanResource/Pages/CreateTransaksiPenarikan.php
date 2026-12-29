<?php

namespace App\Filament\Resources\TransaksiPenarikanResource\Pages;

use App\Filament\Resources\TransaksiPenarikanResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTransaksiPenarikan extends CreateRecord
{
    protected static string $resource = TransaksiPenarikanResource::class;

    protected static bool $canCreateAnother = false;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
