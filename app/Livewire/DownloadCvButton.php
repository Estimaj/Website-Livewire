<?php

namespace App\Livewire;

use Illuminate\Contracts\View\View;
use Livewire\Component;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class DownloadCvButton extends Component
{
    /**
     * Dispatch the download-cv event and stream the CV file.
     */
    public function downloadCv(): BinaryFileResponse
    {
        // Send an event for the cv download
        $this->dispatch('download-cv');

        // returns file to download
        return response()->download(
            public_path('website/cv.pdf'),
            'cv_software_engineer_joao_estima.pdf'
        );
    }

    public function render(): View
    {
        return view('livewire.download-cv-button');
    }
}
