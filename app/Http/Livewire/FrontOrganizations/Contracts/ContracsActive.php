<?php

namespace App\Http\Livewire\FrontOrganizations\Contracts;

use Livewire\Component;

class ContracsActive extends Component
{
    public function render()
    {
        return view('front-organizations.livewire.contracts.contracs-active')
        ->layout('front-organizations.layout.master');
    }
}
