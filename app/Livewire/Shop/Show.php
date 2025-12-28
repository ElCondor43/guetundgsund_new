<?php

namespace App\Livewire\Shop;

use App\Models\Product;
use App\Models\Cart;
use Illuminate\Support\Facades\Session;
use Livewire\Component;

class Show extends Component
{
    public Product $product;

    public $quantity;

    public function mount()
    {
        $this->quantity = 1;
    }

    public function inc()
    {
        $this->quantity++;
    }

    public function dec()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
        ;

    }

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
            ],
            ['quantity' => $this->quantity]
        );

        $this->dispatch('note', message:'Der Artikel wurde hinzugefügt');

    }

    public function deleteSession()
    {
        session()->flush();

        return redirect(request()->header('Referer'));
    }

    public function render()
    {
        return view('livewire.shop.show')->layoutData([
            'title' => $this->product->title,
            'keywords' => '',
            'description' => 'Guet und Gsund by Sylvia Christ'
        ]);
    }
}
