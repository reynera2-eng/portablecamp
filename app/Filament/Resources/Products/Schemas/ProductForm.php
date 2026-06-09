<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nama Produk')
                    ->required()
                    ->maxLength(255),
                Select::make('category')
                    ->label('Kategori')
                    ->options([
                        'Dry Container' => 'Dry Container',
                        'Modifikasi' => 'Modifikasi',
                        'Knock Down' => 'Knock Down',
                        'Reefer' => 'Reefer',
                    ])
                    ->required()
                    ->searchable(),
                Textarea::make('description')
                    ->label('Deskripsi')
                    ->rows(4)
                    ->columnSpanFull(),
                TextInput::make('price')
                    ->label('Harga')
                    ->numeric()
                    ->required()
                    ->prefix('Rp'),
                TextInput::make('specs')
                    ->label('Spesifikasi')
                    ->placeholder('20ft, 33m³, 22 Ton Kapasitas')
                    ->maxLength(255),
                FileUpload::make('image_path')
                    ->label('Gambar Produk')
                    ->image()
                    ->directory('products')
                    ->disk('public')
                    ->columnSpanFull(),
                Toggle::make('is_active')
                    ->label('Aktif')
                    ->default(true),
                Toggle::make('is_featured')
                    ->label('Unggulan'),
            ]);
    }
}
