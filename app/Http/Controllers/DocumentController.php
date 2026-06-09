<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DocumentController extends Controller
{
    public function download(Order $order, $type)
    {
        $user = auth()->user();

        if ($order->user_id !== $user->id && ! $user->is_admin) {
            abort(403);
        }

        $order->load('items');

        if ($type === 'quotation') {
            $pdf = Pdf::loadView('pdf.quotation', compact('order'));
            return $pdf->download('Quotation_PortableCamp_' . $order->id . '.pdf');
        } elseif ($type === 'invoice') {
            $pdf = Pdf::loadView('pdf.invoice', compact('order'));
            return $pdf->download('Invoice_PortableCamp_' . $order->id . '.pdf');
        } elseif ($type === 'receipt') {
            $pdf = Pdf::loadView('pdf.receipt', compact('order'));
            return $pdf->download('Kwitansi_PortableCamp_' . $order->id . '.pdf');
        }

        abort(404);
    }
}
