<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('customer_name')
                    ->label('Nama Pelanggan')
                    ->disabled(),
                Select::make('status')
                    ->label('Status')
                    ->options([
                        'Pending' => 'Pending',
                        'Invoiced' => 'Invoiced',
                        'Paid' => 'Paid',
                    ])
                    ->required(),
                Select::make('type')
                    ->label('Tipe Dokumen')
                    ->options([
                        'Quotation' => 'Quotation',
                        'Invoice' => 'Invoice',
                    ])
                    ->disabled(),
                Textarea::make('delivery_address')
                    ->label('Alamat Pengiriman')
                    ->rows(2)
                    ->disabled()
                    ->columnSpanFull(),
                TextInput::make('delivery_fee')
                    ->label('Ongkos Kirim')
                    ->numeric()
                    ->prefix('Rp')
                    ->disabled(),
                TextInput::make('total_price')
                    ->label('Total Harga')
                    ->numeric()
                    ->prefix('Rp')
                    ->disabled(),
                FileUpload::make('payment_proof')
                    ->label('Bukti Pembayaran')
                    ->image()
                    ->disk('public')
                    ->directory('payment-proofs')
                    ->disabled()
                    ->columnSpanFull(),
                Repeater::make('items')
                    ->label('Item Pesanan')
                    ->relationship()
                    ->schema([
                        TextInput::make('product_name')
                            ->label('Produk')
                            ->disabled(),
                        TextInput::make('qty')
                            ->label('Qty')
                            ->disabled(),
                        TextInput::make('price')
                            ->label('Harga')
                            ->disabled(),
                        TextInput::make('total')
                            ->label('Subtotal')
                            ->disabled(),
                    ])
                    ->columns(4)
                    ->disabled()
                    ->columnSpanFull(),
            ]);
    }
}
