<?php

namespace App\Livewire\Shop;

use App\Models\Cart;
use Livewire\Component;
use Illuminate\Support\Facades\Session;


class Checkout extends Component
{
    public $carts, $total, $shippingCosts, $mwst, $amountMwst;

    public function mount()
    {
        $this->mwst = 2.5;
    }

    public function inc(Cart $cart)
    {
        if($cart->quantity < 99){
            $cart->update([
                'quantity' => $cart->quantity + 1,
            ]);
        }
    }

    public function dec(Cart $cart)
    {
        if ($cart->quantity > 1) {

            $cart->update([
                'quantity' => $cart->quantity - 1,
            ]);
        }
    }

    public function delete(Cart $cart)
    {
        $cart->delete();

        return redirect(request()->header('Referer'));
    }

    public function getTotal($carts)
    {
        foreach($carts as $cart){
            $this->total += $cart->quantity * $cart->price;
        }
    }

    public function getShippingCosts()
    {
        $this->total >= 50
        ? $this->shippingCosts = 0
        : $this->shippingCosts = 7;
    }

    public function getAmountMwst()
    {
        $this->amountMwst = $this->total / 100 * $this->mwst;
    }
    public function render()
    {
        $this->carts = Cart::where('customer_id', '=', Session::get('cartId'))->get();

        $this->total = 0;

        $this->getTotal($this->carts);

        $this->getShippingCosts();

        $this->getAmountMwst();

        return view('livewire.shop.checkout')->layoutData([
            'title' => 'Ihr Warenkorb',
            'keywords' => '',
            'description' => 'Guet und Gsund by Sylvia Christ'
        ]);
    }
}
