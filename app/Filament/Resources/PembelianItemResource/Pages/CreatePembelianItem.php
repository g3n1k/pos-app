<?php

namespace App\Filament\Resources\PembelianItemResource\Pages;

use Filament\Actions\Action;
use App\Filament\Resources\PembelianItemResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\PembelianItemResource\Widgets\PembelianItemWidget;
use Filament\Widgets\Widget;

class CreatePembelianItem extends CreateRecord
{
    protected static string $resource = PembelianItemResource::class;

    protected function getFormActions(): array
    {
        return [
            Action::make('create')
                ->label("Simpan")
                ->submit('create')
                ->keyBindings(['mod+s'])

        ];
    }

    protected function getRedirectUrl(): string
    {
        $id = $this->record->pembelian_id;
        return route(
            'filament.admin.resources.pembelian-items.create',
            ['pembelian_id' => $id]
        );
    }

    protected function getFooterWidgets(): array
    {
        return [
            PembelianItemWidget::make([
                'record' => request('pembelian_id'),
            ]),
        ];
    }

    public function getFooterWidgetsColumns(): int
    {
        return 1;
    }
}
