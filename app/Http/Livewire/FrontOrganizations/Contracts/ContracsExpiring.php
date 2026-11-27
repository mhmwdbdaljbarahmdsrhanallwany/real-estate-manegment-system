<?php

namespace App\Http\Livewire\FrontOrganizations\Contracts;

use Livewire\Component;

class ContracsExpiring extends Component
{
    public function render()
    {
        return view('front-organizations.livewire.contracts.contracs-expiring')
        ->layout('front-organizations.layout.master');
    }
}
