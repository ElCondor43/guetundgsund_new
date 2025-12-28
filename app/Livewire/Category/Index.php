<?php

namespace App\Livewire\Category;

use Livewire\Component;
use App\Models\Category;
use Livewire\Attributes\Validate;

class Index extends Component
{

    #[Validate('required', message: 'Der Name wird benötigt')] 
    public $name;

    public $categoryToEdit;

    #[Validate(rule: 'required', message: 'Der Name wird benötigt')] 
    public $newCategoryName;

    public function deleteCategory(Category $category)
    {
        $category->delete();
    }

    public function editCategory(Category $category)
    {
        $this->categoryToEdit = $category->id;
        
        $this->newCategoryName = $category->name;
    }

    public function cancel()
    {
        $this->categoryToEdit = '';
    }

    public function updateCategory(Category $category)
    {
        $this->validateOnly('newCategoryName');

        $category->update([
            'name' => $this->newCategoryName
        ]);

        $this->categoryToEdit = '';
    }


    public function addCategory()
    {
        $this->validateOnly('name');

        Category::create([
            'name' => $this->name
        ]);

        $this->name = '';
    }

    public function render()
    {
        return view('livewire.category.index', [
            'categories' => Category::get()
        ])->layoutData([
            'title' => 'Welcome',
            'keywords' => '',
            'description' => 'Guet und Gsund by Sylvia Christ'
        ]);
    }

}
