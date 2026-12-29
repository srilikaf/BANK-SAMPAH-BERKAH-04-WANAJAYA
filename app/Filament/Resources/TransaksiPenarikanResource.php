<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Nasabah;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use App\Models\TransaksiPenarikan;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\TransaksiPenarikanResource\Pages;
use App\Filament\Resources\TransaksiPenarikanResource\RelationManagers;
use Filament\Tables\Filters\Filter;

class TransaksiPenarikanResource extends Resource
{
    protected static ?string $model = TransaksiPenarikan::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    public static function getNavigationGroup(): ?string
    {
        return 'Management Transaksi'; // Sesuaikan dengan group yang diinginkan
    }

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            DatePicker::make('tanggal')
                ->label('Tanggal Penarikan')
                ->default(now())
                ->required(),

            Select::make('id_nasabah')
                ->label('Nama Nasabah')
                ->options(Nasabah::all()->pluck('nama_lengkap', 'id'))
                ->required(),

            TextInput::make('jumlah')
                ->label('Jumlah Penarikan')
                // ->mask(RawJs::make('$money($input)'))
                ->numeric()
                ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            TextColumn::make('id')
                ->label('ID Penarikan')
                ->sortable()
                ->searchable(),

            TextColumn::make('tanggal')
                ->label('Tanggal Penarikan')
                ->dateTime('d M Y'),

            TextColumn::make('nasabah.nama_depan')
                ->label('Nama Depan')
                ->searchable(),

            TextColumn::make('nasabah.nama_belakang')
                ->label('Nama Belakang')
                ->searchable(),

            TextColumn::make('jumlah')
                ->label('Jumlah Penarikan')
                ->formatStateUsing(fn (string $state): string => 'Rp ' . number_format($state, 2, ',', '.')),
                
            TextColumn::make('saldo_tersisa')
                ->label('Saldo Tersisa')
                ->formatStateUsing(fn (string $state): string => 'Rp ' . number_format($state, 2, ',', '.')),
            ])
            ->filters([
                Filter::make('tanggal')
                ->form([
                    DatePicker::make('start_date')->label('Tanggal Awal'),
                    DatePicker::make('end_date')->label('Tanggal Akhir'),
                ])
                ->query(function ($query, array $data) {
                    if ($data['start_date'] && $data['end_date']) {
                        $query->whereBetween('tanggal', [$data['start_date'], $data['end_date']]);
                    }
                }),
            ])
            ->actions([
                // Action untuk Download PDF
                Tables\Actions\Action::make('download-pdf')
                ->label('Download PDF') // Label tombol
                ->url(fn ($record) => route('transaksi-penarikan.pdf', ['id' => $record->id])) // URL dengan ID dari record
                ->openUrlInNewTab(), // Membuka PDF di tab baru
                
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
            'index' => Pages\ListTransaksiPenarikans::route('/'),
            'create' => Pages\CreateTransaksiPenarikan::route('/create'),
            'edit' => Pages\EditTransaksiPenarikan::route('/{record}/edit'),
        ];
    }    

    public static function getPluralLabel(): string
    {
        return 'Transaksi Penarikan';
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }
}