<?php

namespace App\Filament\Resources\TabunganResource\Pages;

use App\Filament\Resources\TabunganResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateTabungan extends CreateRecord
{
    protected static string $resource = TabunganResource::class;

    protected static bool $canCreateAnother = false;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $nasabah = \App\Models\Nasabah::find($data['id_nasabah']);
        if ($nasabah) {
            $data['nama'] = $nasabah->nama_depan . ' ' . ($nasabah->nama_belakang ?? '');
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
