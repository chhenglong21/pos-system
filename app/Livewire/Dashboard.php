<?php

namespace App\Livewire;
use App\Models\Sale;
use App\Models\Transaction;
use Carbon\Carbon;
use Livewire\Component;

class Dashboard extends Component
{
    public function render()
    {
        $todaySale = Transaction::whereDate('created_at', Carbon::today()->toDateString())->sum('grand_total');
        $totalOrder = Transaction::whereDate('created_at', Carbon::today()->toDateString())->count();
        $totalQty = Sale::whereDate('created_at', Carbon::today()->toDateString())->sum('qty');
        $recentOrders = Transaction::whereDate('created_at', Carbon::today()->toDateString())->latest()->limit(3)->get();
        return view('livewire.dashboard', compact(
            'todaySale', 
            'totalOrder', 
            'totalQty',
            'recentOrders'
            ));
    }
}
