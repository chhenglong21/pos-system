<?php

namespace App\Livewire;

use App\Models\CompanySystem;
use Livewire\Component;

class CompanyPage extends Component
    {

        public $comp_name = '';
        public $comp_address = '';
        public $comp_phone = '';

        public function mount()
        {
            $company_system = CompanySystem::first();
            if($company_system){
                $this->comp_name = $company_system->comp_name;
                $this->comp_address = $company_system->comp_address;
                $this->comp_phone = $company_system->comp_phone;
            }
        }

        public function SaveData()
        {
            CompanySystem::updateOrCreate(
                [
                    'id' => 1
                ],
                [
                    'comp_name' => $this->comp_name,
                    'comp_address' => $this->comp_address,
                    'comp_phone' => $this->comp_phone
                ]
            );

            session()->flash('success', 'Saved.');
        }

        public function render()
        {
            return view('livewire.company-page');
        }
    }
