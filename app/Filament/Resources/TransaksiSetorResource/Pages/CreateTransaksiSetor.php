<?php

namespace App\Filament\Resources\TransaksiSetorResource\Pages;

use App\Filament\Resources\TransaksiSetorResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTransaksiSetor extends CreateRecord
{
    protected static string $resource = TransaksiSetorResource::class;

    protected static bool $canCreateAnother = false;
    
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
