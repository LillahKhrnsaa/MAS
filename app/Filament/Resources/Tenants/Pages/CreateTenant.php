<?php

namespace App\Filament\Resources\Tenants\Pages;

use App\Filament\Resources\Tenants\TenantResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTenant extends CreateRecord
{
    protected static string $resource = TenantResource::class;

    protected function afterCreate(): void 
    {
        $tenant = $this->getRecord();

        $tenant->domains()->create([
            'domain' => $this->data['domain'],
        ]);
    }
}
