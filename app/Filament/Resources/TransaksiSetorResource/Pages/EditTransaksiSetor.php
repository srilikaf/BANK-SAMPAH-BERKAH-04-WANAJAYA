<?php

namespace App\Filament\Resources\TransaksiSetorResource\Pages;

use App\Filament\Resources\TransaksiSetorResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditTransaksiSetor extends EditRecord
{
    protected static string $resource = TransaksiSetorResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
