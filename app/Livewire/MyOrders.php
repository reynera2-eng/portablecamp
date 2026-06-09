<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;

#[Layout('layouts.storefront')]
class MyOrders extends Component
{
    use WithFileUploads;

    public $paymentProof;
    public $uploadingOrderId = null;

    public function mount()
    {
        // Redirect admin users to Filament admin panel
        if (auth()->user()?->is_admin) {
            return redirect('/admin');
        }
    }

    public function uploadPaymentProof($orderId)
    {
        $this->validate([
            'paymentProof' => 'required|image|max:5120',
        ]);

        $order = Order::where('id', $orderId)
            ->where('user_id', auth()->id())
            ->firstOrFail();

        if (! in_array($order->status, ['Invoiced', 'Pending'])) {
            session()->flash('error', 'Pesanan ini tidak memerlukan bukti pembayaran.');
            return;
        }

        $path = $this->paymentProof->store('payment-proofs', 'public');

        $order->update([
            'payment_proof' => $path,
            'status' => 'Paid',
        ]);

        $this->reset(['paymentProof', 'uploadingOrderId']);
        session()->flash('message', 'Bukti pembayaran berhasil diunggah. Status pesanan diperbarui menjadi Paid.');
    }

    public function setUploadingOrder($orderId)
    {
        $this->uploadingOrderId = $orderId;
        $this->reset('paymentProof');
    }

    public function cancelUpload()
    {
        $this->reset(['paymentProof', 'uploadingOrderId']);
    }

    public function render()
    {
        return view('livewire.my-orders', [
            'orders' => auth()->user()
                ->orders()
                ->with('items')
                ->latest()
                ->get(),
        ]);
    }
}
