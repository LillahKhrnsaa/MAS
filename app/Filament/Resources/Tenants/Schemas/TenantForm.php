<?php

namespace App\Filament\Resources\Tenants\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class TenantForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Sekolah')
                    ->reactive() // supaya bisa trigger perubahan real-time
                    ->afterStateUpdated(function (callable $set, $state) {
                        // Ubah ke lowercase, hilangkan spasi & karakter non-alfanumerik
                        $slug = preg_replace('/[^a-zA-Z0-9]/', '', strtolower($state));
                        // Bentuk domain otomatis
                        $domain = "{$slug}.school-management.test";
                        // Set value ke kolom domain
                        $set('domain', $domain);
                    })
                    ->required(),
                TextInput::make('domain')
                    ->label('Domain')
                    ->placeholder('Akan Terisi Otomatis Dari nama')
                    ->disabled()
                    ->required(),
                TextInput::make('npsn')
                    ->label('NPSN')
                    ->numeric()
                    ->maxLength(20)
                    ->nullable(),
                TextInput::make('jenjang')
                    ->label('Jenjang')
                    ->placeholder('SD / SMP / SMA / SMK')
                    ->nullable(),
                Textarea::make('alamat')
                    ->label('Alamat Sekolah')
                    ->rows(3)
                    ->nullable(),
                FileUpload::make('logo')
                    ->label('Logo Sekolah')
                    ->directory('logos') // disimpan di storage/app/public/logos
                    ->image()
                    ->maxSize(1024) // maksimal 1 MB
                    ->nullable(),
                Toggle::make('status')
                    ->label('Aktifkan Sekolah')
                    ->default(true),
            ]);
    }
}
