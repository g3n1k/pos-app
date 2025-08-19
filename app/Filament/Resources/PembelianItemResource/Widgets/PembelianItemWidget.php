<?php

namespace App\Filament\Resources\PembelianItemResource\Widgets;

use Filament\Tables;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\Summarizers\Summarizer;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\DB;


class PembelianItemWidget extends BaseWidget
{
    public $pembelianId;

    public function mount($record): void
    {
        $this->pembelianId = $record;
    }
    public function table(Table $table): Table
    {
        return $table
            ->query(
                \App\Models\PembelianItem::query()->where('pembelian_id', $this->pembelianId)
            )
            ->columns([
                Tables\Columns\TextColumn::make('barang.nama')
                    ->label('Barang'),
                Tables\Columns\TextColumn::make('jumlah')
                    ->label('Jumlah')
                    ->alignEnd(),
                Tables\Columns\TextColumn::make('harga')
                    ->label('Harga')
                    ->money('idr')
                    ->alignEnd(),
                Tables\Columns\TextColumn::make('subtotal')
                    ->label('Subtotal')
                    ->money('idr')
                    ->getStateUsing(function ($record) {
                        return $record->jumlah * $record->harga;
                    })
                    ->alignEnd()
                    ->summarize(
                        Summarizer::make()
                            ->using(function ($query) {
                                return $query->sum(DB::raw('jumlah * harga'));
                            })
                            ->money('idr')
                    ),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->form([
                        TextInput::make('jumlah')->required(),
                    ]),
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->icon('heroicon-o-trash')
                    ->color('danger')
                    ->modalWidth('md')
                    ->modalHeading('Hapus Barang')
                    ->modalDescription('Hapus barang yang akan dibeli ')
            ]);
    }
}
