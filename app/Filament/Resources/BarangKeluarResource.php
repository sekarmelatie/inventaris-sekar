<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BarangKeluarResource\Pages;
use App\Filament\Resources\BarangKeluarResource\RelationManagers;
use App\Models\BarangKeluar;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BarangKeluarResource extends Resource
{
    protected static ?string $model = BarangKeluar::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Barang Keluar';
    protected static ?string $pluralLabel = 'Barang Keluar';
    protected static ?string $createLabel = 'Buat Barang Keluar';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('barang_id')
                ->label('Nama Barang')
                ->relationship('barang', 'nama_barang')
                ->getOptionLabelFromRecordUsing(fn ($record) => "{$record->nama_barang} | stok={$record->jumlah_stok}")
                ->searchable()
                ->preload()
                ->required(),

            Forms\Components\DatePicker::make('tanggal_keluar')
                ->label('Tanggal Keluar')
                ->default(now())
                ->required(),

            Forms\Components\TextInput::make('jumlah_keluar')
                ->label('Jumlah Keluar')
                ->numeric()
                ->minValue(1)
                ->required(),
            
            Forms\Components\TextInput::make('harga_jual')
                ->label('Harga Jual')
                ->numeric()
                ->required(),

        ]);
            
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
            Tables\Columns\TextColumn::make('barang.nama_barang')
                ->label('Nama Barang')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('tanggal_keluar')
                ->label('Tanggal Keluar')
                ->date(),

            Tables\Columns\TextColumn::make('jumlah_keluar')
                ->label('Jumlah Keluar'),

            Tables\Columns\TextColumn::make('harga_jual')
                ->label('Harga Jual')
                ->money('IDR', true),
                
            Tables\Columns\TextColumn::make('total_harga')
                ->label('Total Harga')
                ->money('IDR', true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()->label('ubah'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListBarangKeluars::route('/'),
            'create' => Pages\CreateBarangKeluar::route('/create'),
            'edit' => Pages\EditBarangKeluar::route('/{record}/edit'),
        ];
    }
}
