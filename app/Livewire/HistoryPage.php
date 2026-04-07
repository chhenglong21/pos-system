<?php

namespace App\Livewire;


use App\Models\Sale;
use App\Models\Transaction;
use Livewire\Component;

class HistoryPage extends Component
{
    public $search;

    public function mount()
    {
        // ទាញយកតម្លៃ ?id=123
        $this->search = request()->query('transaction_id');
    }

    public function delete($id)
    {
        $transaction = Transaction::find($id);
        $itemSales = Sale::where('transaction_id', $id)->get();
        foreach($itemSales as $item) {
            $item->delete();
        }

        $transaction->delete();
    }

    public function render()
    {
        $query = Transaction::query();
        if($this->search){
            $query->where( 'id','like', '%'.$this->search.'%' );
        }

        $transactions = $query->latest()->paginate(4);

        return view('livewire.history-page' ,compact('transactions'));
    }
}
