<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.storefront')]
class ProductCatalog extends Component
{
    public string $filterCategory = '';

    public function addToCart($productId)
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $product = Product::active()->findOrFail($productId);
        $cart = session()->get('cart', []);

        if (isset($cart[$productId])) {
            $cart[$productId]['qty']++;
        } else {
            $cart[$productId] = [
                'name'  => $product->name,
                'qty'   => 1,
                'price' => $product->price,
            ];
        }

        session()->put('cart', $cart);
        session()->flash('message', "\"$product->name\" berhasil ditambahkan ke keranjang!");
    }

    public function render()
    {
        $products = Product::active()
            ->when($this->filterCategory, function ($q) {
                $q->where('category', $this->filterCategory);
            })
            ->orderByDesc('is_featured')
            ->orderBy('name')
            ->get();

        return view('livewire.product-catalog', [
            'products' => $products,
        ]);
    }
}
