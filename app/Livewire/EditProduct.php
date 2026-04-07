<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

class EditProduct extends Component
{
    use WithFileUploads;

    public $productId;
    public $name, $description, $base_price, $selling_price, $category_id, $SKU, $barcode, $quantity;
    public $image; // For new uploads
    public $existingImage; // Current image path from DB

    public function mount($id)
    {
        $product = Product::findOrFail($id);

        $this->productId = $id;
        $this->name = $product->name;
        $this->description = $product->description;
        $this->existingImage = $product->image;
        $this->base_price = $product->base_price;
        $this->selling_price = $product->selling_price;
        $this->category_id = $product->category_id;
        $this->SKU = $product->SKU;
        $this->barcode = $product->barcode;
        $this->quantity = $product->quantity;
    }

    public function update()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:2048', // 2MB Max
            'base_price' => 'nullable|numeric',
            'selling_price' => 'nullable|numeric',
            'category_id' => 'nullable|exists:categories,id',
            'quantity' => 'nullable|integer',
        ]);

        $product = Product::findOrFail($this->productId);

        if ($this->image) {
            // Delete old image if it exists
            if ($product->image){
                Storage::disk('public')->delete($product->image);
            }
            // Store new image
            $path = $this->image->store('images/products', 'public');
            $product->image = $path;
        } elseif ($this->existingImage === null) {
            // If existing image was cleared and no new image uploaded
            if ($product->image){
                Storage::disk('public')->delete($product->image);
            }
            $product->image = null;
        }

        $product->name = $this->name;
        $product->description = $this->description;
        $product->base_price = $this->base_price;
        $product->selling_price = $this->selling_price;
        $product->category_id = $this->category_id;
        $product->SKU = $this->SKU;
        $product->barcode = $this->barcode;
        $product->quantity = $this->quantity;

        $product->save();

        session()->flash('success', 'Product updated successfully');
        return redirect('/products');
    }

    public function deleteImage()
    {
        $this->image = null;
        $this->existingImage = null;
    }

    public function render()
    {
        return view('livewire.edit-product', [
            'categories' => Category::all(),
        ]);
    }
}
