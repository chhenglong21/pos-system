<?php

namespace App\Livewire;


use App\Models\Sale;
use Livewire\Component;

class ItemSale extends Component
{
   
    public $search;
  

    public function render()
    {
      
        $query = Sale::query();
        if($this->search)
        {
            $query->where( 'transaction_id','like', '%'.$this->search.'%' );
        }

        $itemsale = $query->latest()->paginate(4);

        return view('livewire.item-sale', compact('itemsale'));
    }
}
