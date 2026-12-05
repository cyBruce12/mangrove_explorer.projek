<?php

namespace App\Modules\Ai\Services;

use Illuminate\Http\UploadedFile;

class SpeciesIdentifyService
{
    /**
     * Mengidentifikasi spesies dari foto.
     * Integrasi Vision API akan ditambahkan di Tahap 5.
     */
    public function identify(UploadedFile $image): array
    {
        // Placeholder
        return [
            'species_name' => 'Rhizophora apiculata',
            'confidence' => 0.85,
            'source' => 'cloud',
        ];
    }
}