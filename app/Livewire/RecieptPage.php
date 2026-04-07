<?php

namespace App\Livewire;

use App\Models\Sale;
use App\Models\Transaction;
use Livewire\Component;

class RecieptPage extends Component
{
    public $transaction;
    public $saleitem;

    public function mount($id)
    {
        $this->transaction = Transaction::find($id);
        $this->saleitem = Sale::where('transaction_id', $this->transaction->id)->get();
    }

    public function render()
    {
        return view('livewire.reciept-page');
    }
}
