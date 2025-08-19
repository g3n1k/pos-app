<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PembelianItemResource\Pages;
use App\Filament\Resources\PembelianItemResource\RelationManagers;
use App\Models\PembelianItem;
use App\Models\Barang;
use Filament\Forms\Set;
use App\Models\Pembelian;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\FormsComponent;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Grid;
use Filament\Forms\Get;

class PembelianItemResource extends Resource
{
    protected static ?string $model = PembelianItem::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        $pembelian = new Pembelian();
        if (request()->filled('pembelian_id')) {
            $pembelian = Pembelian::find(request('pembelian_id'));
        }
        return $form
            ->schema([
                Grid::make()
                    ->schema([

                        Forms\Components\DatePicker::make('tanggal')
                            ->label('Tanggal Pembelian')
                            ->required()
                            ->default($pembelian->tanggal)
                            ->disabled(),

                        Forms\Components\TextInput::make('supplier_id')
                            ->label('Supplier')
                            ->required()
                            ->default($pembelian->supplier?->nama)
                            ->disabled(),

                        Forms\Components\TextInput::make('no_hp')
                            ->label('No Handphone')
                            ->required()
                            ->default($pembelian->supplier?->no_hp)
                            ->disabled(),
                    ])->columns(3),
                Grid::make()
                    ->schema([
                        Forms\Components\Select::make('barang_id')
                            ->label('Barang')
                            ->searchable()
                            ->required()
                            ->options(Barang::all()->pluck('nama', 'id'))
                            ->reactive()
                            ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                $barang = Barang::find($state);
                                $set('harga', $barang->harga ?? null);
                                $jumlah = $get('jumlah');
                                $total = $jumlah * $barang->harga;
                                $set('total', 'Rp. ' . number_format($total, 0, ',', '.'));
                            }),

                        Forms\Components\TextInput::make('harga')
                            ->label('Harga')
                            ->required()
                            ->default(0),

                        Forms\Components\TextInput::make('jumlah')
                            ->label('Jumlah')
                            ->required()
                            ->default(1)
                            ->reactive()
                            ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                $jumlah = $state;
                                $harga = $get('harga');
                                $total = $jumlah * $harga;
                                $set('total', 'Rp. ' . number_format($total, 0, ',', '.'));
                            }),
                        Forms\Components\TextInput::make('total')
                            ->label('Total')
                            ->required()
                            ->default(0)
                            ->disabled(),
                    ])->columns(4),

                Forms\Components\Hidden::make('pembelian_id')
                    ->default(request('pembelian_id')),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                //
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListPembelianItems::route('/'),
            'create' => Pages\CreatePembelianItem::route('/create'),
            'edit' => Pages\EditPembelianItem::route('/{record}/edit'),
        ];
    }
}
