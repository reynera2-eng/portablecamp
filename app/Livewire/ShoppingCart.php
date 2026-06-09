<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\OrderItem;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\DB;

#[Layout('layouts.storefront')]
class ShoppingCart extends Component
{
    public $delivery_requested = false;
    public $delivery_address;
    public $delivery_fee = 0;
    
    public function updatedDeliveryRequested($value)
    {
        if (! $value) {
            $this->delivery_address = null;
            $this->delivery_fee = 0;
        }
    }

    public function removeFromCart($productId)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$productId])) {
            unset($cart[$productId]);
            session()->put('cart', $cart);
        }
    }

    public function clearCart()
    {
        session()->forget('cart');
    }

    public function updateQty($productId, $qty)
    {
        $cart = session()->get('cart', []);
        if (isset($cart[$productId]) && $qty > 0) {
            $cart[$productId]['qty'] = $qty;
            session()->put('cart', $cart);
        }
    }

    public function processCheckout($type)
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            session()->flash('error', 'Keranjang belanja kosong.');
            return;
        }

        if (! $this->delivery_requested) {
            $this->delivery_address = null;
            $this->delivery_fee = 0;
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }
        $total += (float) $this->delivery_fee;

        try {
            DB::beginTransaction();
            
            $order = Order::create([
                'user_id' => auth()->id(),
                'customer_name' => auth()->user()->name,
                'total_price' => $total,
                'status' => $type === 'invoice' ? 'Invoiced' : 'Pending',
                'type' => $type === 'invoice' ? 'Invoice' : 'Quotation',
                'delivery_address' => $this->delivery_address,
                'delivery_fee' => $this->delivery_fee,
            ]);

            foreach ($cart as $id => $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'product_name' => $item['name'],
                    'qty' => $item['qty'],
                    'price' => $item['price'],
                    'total' => $item['price'] * $item['qty'],
                ]);
            }

            DB::commit();

            session()->forget('cart');

            return redirect()->route('document.download', ['order' => $order->id, 'type' => $type]);

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.shopping-cart', [
            'cart' => session()->get('cart', [])
        ]);
    }
}
