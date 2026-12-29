<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Nasabah;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\NasabahResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\NasabahResource\RelationManagers;

class NasabahResource extends Resource
{
    protected static ?string $model = Nasabah::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    public static function getNavigationGroup(): ?string
    {
        return 'Management Data'; // Sesuaikan dengan group yang diinginkan
    }

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            TextInput::make('nama_depan')
            ->label('Nama Depan')
            ->required()
            ->placeholder('Masukkan Nama Depan'),

            TextInput::make('nama_belakang')
            ->label('Nama Belakang')
            ->nullable()
            ->placeholder('Masukkan Nama Belakang'),

            TextInput::make('alamat')
            ->label('Alamat')
            ->required()
            ->placeholder('Masukkan Alamat'),

            TextInput::make('telpon')
            ->label('No. Telpon')
            ->tel()
            ->placeholder('Masukkan No. Telpon'),

        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            TextColumn::make('id')
                ->label('ID Nasabah')
                ->sortable()
                ->searchable(),

            TextColumn::make('nama_depan')
                ->label('Nama Depan')
                ->sortable()
                ->searchable(),

            TextColumn::make('nama_belakang')
                ->label('Nama Belakang')
                ->searchable(),

            TextColumn::make('alamat')
                ->label('Alamat')
                ->limit(30)
                ->searchable(),

            TextColumn::make('telpon')
                ->label('No. Telepon')
                ->searchable(),

            TextColumn::make('saldo')
                ->label('Saldo')
                ->sortable()
                ->formatStateUsing(fn (string $state): string => 'Rp ' . number_format($state, 2, ',', '.')),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateActions([
                Tables\Actions\CreateAction::make(),
            ]);
    }
    
    public static function getRelations(): array
    {
        return [
            //
        ];
    }
    
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNasabahs::route('/'),
            'create' => Pages\CreateNasabah::route('/create'),
            'edit' => Pages\EditNasabah::route('/{record}/edit'),
        ];
    }    

    // Mengganti nama menu
    public static function getPluralLabel(): string
    {
         return 'Nasabah';
    }
}
