<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BarangMasukResource\Pages;
use App\Filament\Resources\BarangMasukResource\RelationManagers;
use App\Models\BarangMasuk;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class BarangMasukResource extends Resource
{
    protected static ?string $model = BarangMasuk::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationLabel = 'Barang Masuk';
    protected static ?string $pluralLabel = 'Barang Masuk';
    protected static ?string $createLabel = 'Buat Barang Masuk';


    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('barang_id')
                ->label('Nama Barang')
                ->relationship('barang', 'nama_barang')
                ->searchable()
                ->preload()
                ->required(),

            Forms\Components\Select::make('supplier_id')
                ->label('Supplier')
                ->relationship('supplier', 'nama_supplier')
                ->searchable()
                ->preload()
                ->required(),

            Forms\Components\DatePicker::make('tanggal_masuk')
                ->label('Tanggal Masuk')
                ->default(now())
                ->required(),

            Forms\Components\TextInput::make('jumlah_masuk')
                ->label('Jumlah Masuk')
                ->numeric()
                ->required(),

            Forms\Components\TextInput::make('harga_beli')
                ->label('Harga Beli')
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

            Tables\Columns\TextColumn::make('tanggal_masuk')
                ->label('Tanggal Masuk')
                ->date(),

            Tables\Columns\TextColumn::make('jumlah_masuk')
                ->label('Jumlah Masuk'),

            Tables\Columns\TextColumn::make('harga_beli')
                ->label('Harga Beli')
                ->money('IDR', true),

            Tables\Columns\TextColumn::make('total_harga')
                ->label('Total Harga')
                ->money('IDR', true),

            Tables\Columns\TextColumn::make('supplier.nama_supplier')
                ->label('Supplier')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('created_at')
                ->label('Dibuat')
                ->dateTime()
                ->toggleable(isToggledHiddenByDefault: true),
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
            'index' => Pages\ListBarangMasuks::route('/'),
            'create' => Pages\CreateBarangMasuk::route('/create'),
            'edit' => Pages\EditBarangMasuk::route('/{record}/edit'),
        ];
    }
}
