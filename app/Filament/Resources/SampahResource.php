<?php

namespace App\Filament\Resources;

use Filament\Forms;
use Filament\Tables;
use App\Models\Sampah;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Support\RawJs;
use Filament\Resources\Resource;
use Filament\Forms\Components\Select;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Illuminate\Database\Eloquent\Builder;
use App\Filament\Resources\SampahResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Resources\SampahResource\RelationManagers;

class SampahResource extends Resource
{
    protected static ?string $model = Sampah::class;

    protected static ?string $navigationIcon = 'heroicon-o-trash';

    public static function getNavigationGroup(): ?string
    {
        return 'Management Data'; // Sesuaikan dengan group yang diinginkan
    }

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            Select::make('jenis_sampah')
            ->label('Jenis Sampah')
            ->options([
                'Plastik' => 'Plastik',
                'Kaca' => 'Kaca',
                'Kertas' => 'Kertas',
                'Logam' => 'Logam',
                'Lainnya' => 'Lainnya',
            ])
            ->required()
            ->placeholder('Pilih jenis sampah'),

            TextInput::make('nama_sampah')
            ->label('Nama Sampah')
            ->required()
            ->placeholder('Masukkan nama sampah'),

            TextInput::make('harga_per_kg')
                ->label('Harga per KG')
                ->mask(RawJs::make('$money($input)'))
                ->numeric()
                ->required()
                ->placeholder('Masukkan harga per kilogram'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
        ->columns([
            TextColumn::make('id')
                ->label('ID Sampah')
                ->sortable()
                ->searchable(),

            TextColumn::make('jenis_sampah')
                ->label('Jenis Sampah')
                ->sortable()
                ->searchable(),

            TextColumn::make('nama_sampah')
                ->label('Nama Sampah')
                ->sortable()
                ->searchable(),

            TextColumn::make('harga_per_kg')
                ->label('Harga per KG')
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
            'index' => Pages\ListSampahs::route('/'),
            'create' => Pages\CreateSampah::route('/create'),
            'edit' => Pages\EditSampah::route('/{record}/edit'),
        ];
    }    

    // Mengganti nama menu
    public static function getPluralLabel(): string
    {
        return 'Sampah';
    }
}
