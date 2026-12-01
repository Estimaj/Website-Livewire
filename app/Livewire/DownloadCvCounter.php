<?php

namespace App\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Attributes\Reactive;
use Livewire\Component;

class DownloadCvCounter extends Component
{
    #[Reactive]
    public int $count;

    public function render(): View
    {
        return view('livewire.download-cv-counter');
    }
}
