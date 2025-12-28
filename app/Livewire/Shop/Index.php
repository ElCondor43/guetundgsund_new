<?php

namespace App\Livewire\Shop;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class Index extends Component
{
    public function addToCart(Product $product)
    {

        if (!Session::get('cartId')) {
            Session::put('cartId', random_int(100000, 200000));
        }

        Cart::updateOrCreate(
            [
                'customer_id' => Session::get('cartId'),
                'status' => 'offen',
                'price' => $product->price,
                'product_id' => $product->id,
                'product_name' => $product->title,
                'short_description' => $product->short_description,
                'long_description' => $product->long_description,
                'picture_path' => $product->picture_path,
                'quantity' => 1,
            ],
        );

        $this->dispatch('note', message:'Der Artikel wurde hinzugefügt');

    }
    public function render()
    {
        return view('livewire.shop.index', [
            'products' => Product::where('active', '=', 'true')->get()
        ])->layoutData([
                    'title' => 'Shop',
                    'keywords' => '',
                    'description' => 'Guet und Gsund by Sylvia Christ'
                ]);
    }
}
