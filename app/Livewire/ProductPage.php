<?php

namespace App\Livewire;

use App\Models\Product;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithPagination;

class ProductPage extends Component
    {
        use WithPagination;
            
        public $search;

        public function delete($id)
        {
            $product = Product::find($id);

            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $product->delete();
            session()->flash('remove', 'Product removed successfully');
      
        }

        public function render()
        {
            $query = Product::query();

            if($this->search){
                $query->where('name' , 'like', '%'.$this->search.'%');
            }

            $products = $query->paginate(4);

            $totalProducts = Product::count();
            $totalQuantity = Product::sum('quantity');

            return view('livewire.product-page', compact('products', 'totalProducts', 'totalQuantity'));
        }
    }
