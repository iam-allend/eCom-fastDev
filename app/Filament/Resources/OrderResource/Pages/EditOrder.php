<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $total = 0;

        if (isset($data['items'])) {
            foreach ($data['items'] as $item) {
                $total += $item['subtotal'];
            }
        }

        $data['total'] = $total;

        return $data;
    }

}
