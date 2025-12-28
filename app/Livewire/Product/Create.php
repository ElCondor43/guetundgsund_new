<?php

namespace App\Livewire\Product;

use App\Models\Category;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Livewire\Forms\ProductForm;

class Create extends Component
{
    use WithFileUploads;

    public ProductForm $form;

    public function saveProduct()
    {
        $this->form->store();

        return redirect(route('products.index'));
    }

    public function render()
    {
        return view('livewire.product.create', [
            'categories' => Category::get()
        ])->layoutData([
            'title' => 'Welcome',
            'keywords' => '',
            'description' => 'Guet und Gsund by Sylvia Christ'
        ]);
    }
}
