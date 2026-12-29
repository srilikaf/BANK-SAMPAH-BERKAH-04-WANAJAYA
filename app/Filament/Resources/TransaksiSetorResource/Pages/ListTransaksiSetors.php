<?php

namespace App\Filament\Resources\TransaksiSetorResource\Pages;

use App\Filament\Resources\TransaksiSetorResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTransaksiSetors extends ListRecords
{
    protected static string $resource = TransaksiSetorResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
            ->label('Tambah Transaksi Setor'),
        ];
    }
}
