<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Tabungan;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\TabunganResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\TabunganResource\RelationManagers;

class TabunganResource extends Resource
{
    protected static ?string $model = Tabungan::class;

    protected static ?string $navigationIcon = 'heroicon-o-wallet';

    public static function getNavigationGroup(): ?string
    {
        return 'Management Data'; // Sesuaikan dengan group yang diinginkan
    }
    
    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            Select::make('id_nasabah')
                ->relationship('nasabah', 'nama_depan') // Relasi dengan tabel nasabah
                ->label('Nasabah')
                ->required()
                ->reactive()
                ->afterStateUpdated(function (callable $set, $state) {
                    // Setelah nasabah dipilih, nama tabungan otomatis diatur
                    $nasabah = \App\Models\Nasabah::find($state);
                    if ($nasabah) {
                        $set('nama', $nasabah->nama_depan . ' ' . ($nasabah->nama_belakang ?? ''));
                    }
            }),

            TextInput::make('nama')
                ->label('Nama Tabungan')
                ->required()
                ->disabled()
                ->default(function (?array $state) {
                    // Berikan nilai default saat id_nasabah dipilih
                    if (isset($state['id_nasabah'])) {
                        $nasabah = \App\Models\Nasabah::find($state['id_nasabah']);
                        return $nasabah ? $nasabah->nama_depan . ' ' . ($nasabah->nama_belakang ?? '') : null;
                    }
                    return null;
                }),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            TextColumn::make('id')
                ->label('ID Tabungan')
                ->sortable()
                ->searchable(),

            TextColumn::make('id_nasabah')
                ->label('ID Nasabah')
                ->sortable()
                ->searchable(),
            
            TextColumn::make('nama')
                ->label('Nama Nasabah')
                ->sortable()
                ->searchable(),
            
            TextColumn::make('saldo')
                ->label('Saldo')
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
            'index' => Pages\ListTabungans::route('/'),
            'create' => Pages\CreateTabungan::route('/create'),
            'edit' => Pages\EditTabungan::route('/{record}/edit'),
        ];
    }    

    // Mengganti nama menu
    public static function getPluralLabel(): string
    {
        return 'Tabungan';
    }

}