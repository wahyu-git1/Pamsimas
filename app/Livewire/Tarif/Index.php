<?php
namespace App\Livewire\Tarif;

use Livewire\Component;

class Index extends Component
{
    public function render()
    {
        return view('livewire.tarif.index')
            ->layout('layouts.app');
    }
}