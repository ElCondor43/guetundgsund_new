<?php

namespace App\Livewire\Product;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search, $selectedCategory, $sortCol;

    protected function search($query)
    {

        return $this->search === ''
            ? $query
            : $query->where('title', 'like', '%' . $this->search . '%');

    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function order()
    {
        return $this->sortCol === ''
        ? Product::orderBy('title')
        : Product::orderBy($this->sortCol);
    }

    public function deleteProduct($id)
    {

        $product = Product::findOrFail($id);

        // Delete Product Image
        if (file_exists(public_path('img/') . $product->picture_path)) {
            unlink(public_path('img/') . $product->picture_path);
        }

        $product->delete();
    }

    public function render()
    {

        $query = $this->order();

        $query = $this->search($query);

        if($this->selectedCategory){
            $query = $query->where('category_id', '=', $this->selectedCategory);
        }

        return view('livewire.product.index', [
            'products' => $query->paginate(10),
            'categories' => Category::get()
        ])->layoutData([
            'title' => 'Welcome',
            'keywords' => '',
            'description' => 'Guet und Gsund by Sylvia Christ'
        ]);
    }
}
