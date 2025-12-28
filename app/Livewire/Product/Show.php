<?php

namespace App\Livewire\Product;

use App\Models\Category;
use App\Models\Description;
use App\Models\Product;
use Livewire\Component;

class Show extends Component
{
    public Product $product;

    public function deleteDescription(Description $description)
    {
        $description->delete();
    }

    public function orderUp(Description $description)
    {
        Description::where('product_id', '=', $this->product->id)
            ->where('order', '=', $description->order - 1)
            ->update([
                'order' => $description->order,
            ]);

        $description->update([
            'order' => $description->order - 1,
        ]);
    }

    public function orderDown(Description $description)
    {
        Description::where('product_id', '=', $this->product->id)
            ->where('order', '=', $description->order + 1)
            ->update([
                'order' => $description->order,
            ]);

        $description->update([
            'order' => $description->order + 1,
        ]);
    }
    public function render()
    {
        return view('livewire.product.show', [
            'categories' => Category::get()
        ])->layoutData([
            'title' => 'Welcome',
            'keywords' => '',
            'description' => 'Guet und Gsund by Sylvia Christ'
        ]);
    }
}
