<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Storage;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->label('No. Order')
                    ->formatStateUsing(fn ($state) => '#' . str_pad($state, 5, '0', STR_PAD_LEFT))
                    ->sortable(),
                TextColumn::make('customer_name')
                    ->label('Pelanggan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('type')
                    ->label('Tipe')
                    ->badge(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Pending' => 'warning',
                        'Invoiced' => 'info',
                        'Paid' => 'success',
                        default => 'gray',
                    }),
                TextColumn::make('total_price')
                    ->label('Total')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.'))
                    ->sortable(),
                TextColumn::make('payment_proof')
                    ->label('Bukti Bayar')
                    ->formatStateUsing(fn ($state) => $state ? 'Sudah upload' : 'Belum ada')
                    ->color(fn ($state) => $state ? 'success' : 'gray'),
                TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'Pending' => 'Pending',
                        'Invoiced' => 'Invoiced',
                        'Paid' => 'Paid',
                    ]),
                SelectFilter::make('type')
                    ->label('Tipe')
                    ->options([
                        'Quotation' => 'Quotation',
                        'Invoice' => 'Invoice',
                    ]),
            ])
            ->recordActions([
                Action::make('quotation')
                    ->label('Quotation')
                    ->icon('heroicon-o-document-text')
                    ->url(fn (Order $record) => route('document.download', ['order' => $record->id, 'type' => 'quotation']))
                    ->openUrlInNewTab(),
                Action::make('invoice')
                    ->label('Invoice')
                    ->icon('heroicon-o-document-currency-dollar')
                    ->url(fn (Order $record) => route('document.download', ['order' => $record->id, 'type' => 'invoice']))
                    ->openUrlInNewTab(),
                Action::make('view_proof')
                    ->label('Lihat Bukti')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Order $record) => $record->payment_proof ? Storage::url($record->payment_proof) : null)
                    ->openUrlInNewTab()
                    ->visible(fn (Order $record) => (bool) $record->payment_proof),
                Action::make('upload_proof')
                    ->label('Upload Bukti')
                    ->form([
                        FileUpload::make('proof')
                            ->directory('payment_proofs')
                            ->acceptedFileTypes(['image/*', 'application/pdf'])
                            ->required(),
                    ])
                    ->action(function (Order $record, array $data) {
                        $record->payment_proof = $data['proof'];
                        $record->save();

                        Notification::make()->success()->title('Bukti diunggah')->send();
                    }),
                Action::make('confirm_payment')
                    ->label('Konfirmasi Pembayaran')
                    ->icon('heroicon-o-check')
                    ->action(function (Order $record) {
                        $record->payment_confirmed = true;
                        $record->status = 'Paid';
                        $record->save();

                        Notification::make()->success()->title('Pembayaran terkonfirmasi')->send();
                    })
                    ->visible(fn (Order $record) => $record->payment_proof && ! $record->payment_confirmed),
                Action::make('issue_receipt')
                    ->label('Terbitkan Kwitansi')
                    ->icon('heroicon-o-document-text')
                    ->action(function (Order $record) {
                        if ($record->status !== 'Paid') {
                            Notification::make()->danger()->title('Order belum lunas')->send();
                            return;
                        }

                        // Generate receipt PDF
                        $record->load('items');
                        $pdf = Pdf::loadView('pdf.receipt', ['order' => $record]);
                        $filename = 'receipts/receipt_' . $record->id . '.pdf';
                        Storage::put($filename, $pdf->output());

                        $record->receipt_issued = true;
                        $record->receipt_file = $filename;
                        $record->save();

                        Notification::make()->success()->title('Kwitansi diterbitkan')->send();
                    })
                    ->visible(fn (Order $record) => $record->status === 'Paid' && ! $record->receipt_issued),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
