<?php

namespace App\Filament\Resources\OrderResource\Pages;

use App\Filament\Resources\OrderResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateOrder extends CreateRecord
{
    protected static string $resource = OrderResource::class;
    protected function mutateFormDataBeforeCreate(array $data): array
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
