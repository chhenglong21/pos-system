<?php

namespace App\Livewire;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SystemSetting;
use App\Models\Transaction;
// use auth;
use Livewire\Component;

class SalePage extends Component
{
    public $carts = [];
    public $search ='';
    public $sub_total = 0;
    public $grand_total = 0;
    public $grand_total_kh = 0;
    public $exchange_rate = 0;
    public $discount = 0;

    public $newTransactionId;

    public function mount()
    {
        $this->exchange_rate = SystemSetting::first()->exchange_rate ?? 0;
        $this->discount = SystemSetting::first()->discount ?? 0;
    }

    public function selectProduct($id)
    {
        $product = Product::find($id);

        $found = false;

        foreach ($this->carts as $index => $cart) {
            if($cart['name'] == $product->name) {
                $this->carts[$index]['qty'] = $this->carts[$index]['qty'] + 1;
                $found = true;
                break;
            } 
        }
        
        if(!$found){
            array_push($this->carts, [
                "id" => $product->id,
                "name" => $product->name,
                "qty" => 1,
                "price" => $product->selling_price
            ]);
        }

        $this->search = "";  
        $this->calculateSubtotal();

    }

     public function removeCart($index)
    {
        unset($this->carts[$index]);
        $this->calculateSubtotal();
    
    }

    public function increaseQty($index)
    {
        $this->carts[$index]['qty'] = $this->carts[$index]['qty'] + 1;
         $this->calculateSubtotal();
        
    }

    public function decreaseQty($index)
    {
        if($this->carts[$index]['qty'] == 1) {
            unset($this->carts[$index]);
        } else {
            $this->carts[$index]['qty'] = $this->carts[$index]['qty'] - 1;
        }

         $this->calculateSubtotal();
    }

    public function calculateSubtotal()
    {
        $this->sub_total = 0;
        foreach($this->carts as $cart) {
            $this->sub_total += $cart["qty"] * $cart["price"];
        }

        $this->calculateGrandtotal();

    }

     public function calculateGrandtotal()
    {
        $this->grand_total = $this->sub_total - ($this->sub_total * $this->discount / 100);
        $this->grand_total_kh = $this->grand_total * $this->exchange_rate;
    }

    public function checkout()
    {
         if(count($this->carts)  == 0){
            session()->flash('error', 'Please select product.');
            return;
        }

        $transaction = Transaction::create([
            'sub_total' => $this->sub_total,
            'discount' => $this->discount, 
            'grand_total' => $this->grand_total,
            'user_id' => auth()->user->id ?? "1",
        ]);

        $this->newTransactionId = $transaction->id;

        foreach($this->carts as $product){
            Sale::create([
                'product_id' => $product['id'],
                'user_id' => auth()->user->id ?? "1",
                'qty' => $product['qty'],
                'transaction_id' => $transaction->id,
            ]);
        }
       
        $this->sub_total = 0;
        $this->grand_total = 0;
        $this->carts = [];

        session()->flash('success', 'Checked out successfully');

    }

    public function render()
    {
        $query = Product::query();
        if($this->search)
        {
            $query->where( 'name','like', '%'.$this->search.'%' )->orWhere('barcode','like', '%'.$this->search.'%');
        }
        $products =$query->limit(10)->get();
        $carts = $this->carts;
        $sub_total = $this->sub_total;
        
        return view('livewire.sale-page', compact('products', 'carts', 'sub_total'));
    }
}
