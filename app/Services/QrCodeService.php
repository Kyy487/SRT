<?php

namespace App\Services;

use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrCodeService
{
    public function svg(string $url): string
    {
        return (string) QrCode::format('svg')
            ->size(200)
            ->margin(1)
            ->errorCorrection('M')
            ->generate($url);
    }

    public function dataUri(string $url): string
    {
        return 'data:image/svg+xml;base64,'.base64_encode($this->svg($url));
    }
}
