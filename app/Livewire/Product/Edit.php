<?php

namespace App\Livewire\Product;

use Livewire\Component;
use App\Models\Category;
use App\Models\Product;
use Livewire\WithFileUploads;
use App\Livewire\Forms\ProductEditForm;

class Edit extends Component
{
    use WithFileUploads;

    public ProductEditForm $form;
 
    public function mount(Product $product)
    {
        $this->form->setProduct($product);
    }
 
    public function saveProduct()
    {
        $this->form->update();
 
        return $this->redirect(route('products.show', $this->form->id));
    }
    public function render()
    {
        return view('livewire.product.edit', [
            'categories' => Category::get()
        ])->layoutData([
            'title' => 'Welcome',
            'keywords' => '',
            'description' => 'Guet und Gsund by Sylvia Christ'
        ]);
    }
}
