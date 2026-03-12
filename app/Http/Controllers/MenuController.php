<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class MenuController extends Controller
{
    /**
     * Genera la imagen del QR para un restaurante específico.
     */
    public function generateQr($slug)
    {
        $urlEscaner = env('FRONT_URL') . "menu/{$slug}";
        // dd($urlEscaner);

        $qrImage = QrCode::format('svg')
            ->size(300)
            ->margin(1)
            ->errorCorrection('H')
            ->generate($urlEscaner);

        return response($qrImage)->header('Content-Type', 'image/svg+xml');
    }
}
