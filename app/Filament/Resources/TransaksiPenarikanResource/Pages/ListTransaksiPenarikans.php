<?php

namespace App\Filament\Resources\TransaksiPenarikanResource\Pages;

use App\Filament\Resources\TransaksiPenarikanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListTransaksiPenarikans extends ListRecords
{
    protected static string $resource = TransaksiPenarikanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
            ->label('Tambah Transaksi Penarikan'),
        ];
    }
}
