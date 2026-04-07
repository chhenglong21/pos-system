<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\SystemSetting;

class SettingPage extends Component
{
    public $exchange_rate = 0;
    public $discount = 0;

    public function mount()
    {
        $system_setting = SystemSetting::first();
        if($system_setting){
            $this->exchange_rate = $system_setting->exchange_rate;
            $this->discount = $system_setting->discount;
        }
    }

    public function updatedExchangerate()
    {
        SystemSetting::updateOrCreate(
            [
                'id' => 1
            ], 
            [
                'exchange_rate' => $this->exchange_rate
            ]
        );

        session()->flash('success', 'Saved.');
    }

    public function updatedDiscount()
    {
        SystemSetting::updateOrCreate(
            [
                'id' => 1
            ], 
            [
                'discount' => $this->discount
            ]
        );

        session()->flash('success', 'Saved.');
    }


    public function render()
    {
        return view('livewire.setting-page');
    }
}
