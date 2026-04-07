<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithFileUploads;
use validation;

class AddProduct extends Component
{
    use WithFileUploads;
    public $name, $description, $image, $base_price, $selling_price, $category_id, $SKU, $barcode, $quantity;

    public function save()
    {
        // $this->validation([
        //     'quantity' => 'min:0',
        //      'image' => 'image|max:2048'
        // ], [
        //     'quantity.min' => 'Please enter number greater than 0',
        // ]);

        if($this->image){
             // store image in public folder
            $path = $this->image->store('images/products', 'public');
        }

        Product::create([
            'name' => $this->name,
            'description' => $this->description,
            'image' => $path,
            'base_price' => $this->base_price,
            'selling_price' => $this->selling_price,
            'category_id' => $this->category_id,
            'SKU' => $this->SKU,
            'barcode' => $this->barcode,
            'quantity' => $this->quantity,
        ]);

        session()->flash('success', 'Product saved successfully');
        $this->resetall();

    }

    public function render()
    {
        $categories = Category::get();
        return view('livewire.add-product', compact('categories'));
    }

    public function resetall()
    {
        $this->name = '';
        $this->description = '';
        $this->image = '';
        $this->base_price = '';
        $this->selling_price = '';
        $this->category_id = '';
        $this->SKU = '';
        $this->barcode = '';
        $this->quantity = '';

    }
}
