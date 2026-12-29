<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Nasabah;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Support\RawJs;
use App\Models\TransaksiSetor;
use Filament\Resources\Resource;
use Filament\Tables\Filters\Filter;
use Illuminate\Notifications\Action;
use Filament\Forms\Components\Select;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\TransaksiSetorResource\Pages;
use App\Filament\Resources\TransaksiSetorResource\RelationManagers;

class TransaksiSetorResource extends Resource
{
    protected static ?string $model = TransaksiSetor::class;

    protected static ?string $navigationIcon = 'heroicon-o-calculator';

    public static function getNavigationGroup(): ?string
    {
        return 'Management Transaksi'; // Sesuaikan dengan group yang diinginkan
    }

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            DatePicker::make('tanggal')
                ->label('Tanggal')
                ->required(),

            Select::make('id_nasabah')
                ->label('Nama Nasabah')
                ->options(Nasabah::all()->pluck('nama_lengkap', 'id')) // Mengambil nama_lengkap dari accesso
                ->required(),

            TextInput::make('nama_sampah')
                ->label('Nama Sampah')
                ->required(),

            TextInput::make('berat')
                ->label('Berat (kg)')
                ->numeric()
                ->required(),

            TextInput::make('harga_per_kg')
                ->label('Harga per Kg')
                ->mask(RawJs::make('$money($input)'))
                ->numeric()
                ->required(),
            
            TextInput::make('total_harga')
                ->label('Total Harga')
                ->numeric()
                ->disabled()
                ->dehydrateStateUsing(fn ($state, $get) => $get('berat') * $get('harga_per_kg')),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            TextColumn::make('id')
                ->label('ID Setor')
                ->searchable(),

            TextColumn::make('tanggal')
                ->label('Tanggal')
                ->dateTime('d M Y'),

            TextColumn::make('nasabah.nama_depan')
                ->label('Nama Depan')
                ->searchable(),

            TextColumn::make('nasabah.nama_belakang')
                ->label('Nama Belakang')
                ->searchable(),
                
            TextColumn::make('nama_sampah')
                ->label('Nama Sampah'),

            TextColumn::make('berat')
                ->label('Berat (kg)')
                ->formatStateUsing(function ($state) {
                    // Menggunakan number_format untuk menghapus angka nol
                    return number_format($state, 0); // Tidak menampilkan angka desimal
                }),
                // ->alignCenter(),
            
            TextColumn::make('harga_per_kg')
                ->label('Harga per Kg')
                ->formatStateUsing(fn (string $state): string => 'Rp ' . number_format($state, 2, ',', '.')),

            TextColumn::make('total_harga')
                ->label('Total Harga')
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
                ->url(fn ($record) => route('transaksi-setor.pdf', ['id' => $record->id])) // URL dengan ID dari record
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
            'index' => Pages\ListTransaksiSetors::route('/'),
            'create' => Pages\CreateTransaksiSetor::route('/create'),
            'edit' => Pages\EditTransaksiSetor::route('/{record}/edit'),
        ];
    }    

     // Mengganti nama menu
    public static function getPluralLabel(): string
    {
        return 'Transaksi Setor';
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('nasabah', function ($query) {
                $search = request('search'); // Ambil input pencarian
                $query->where('nama_depan', 'like', "%$search%")
                    ->orWhere('nama_belakang', 'like', "%$search%");
            });
    }

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

}