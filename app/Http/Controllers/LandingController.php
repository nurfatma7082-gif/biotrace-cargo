<?php

namespace App\Http\Controllers;

use App\Services\CurrencyService;
use App\Services\MedicalNewsService;
use App\Services\WeatherService;
use Illuminate\Support\Facades\View;

class LandingController extends Controller
{
    public function __construct(
        protected WeatherService $weatherService,
        protected CurrencyService $currencyService,
        protected MedicalNewsService $newsService
    ) {}

    /**
     * Show the public landing page (Halaman Utama) with live API telemetry and medical theme.
     */
    public function index()
    {
        $fxData = $this->currencyService->getLiveRates();
        $weather = $this->weatherService->getWeatherAt(-6.1970, 106.8480, 'jakarta_top');
        $globalNews = array_slice($this->newsService->getGlobalMedicalNews(), 0, 3);

        $transport = [
            ['title' => 'Darat & Ambulans Termal', 'desc' => 'Armada berpendingin aktif rumah sakit ke bandara.', 'icon' => 'truck'],
            ['title' => 'Kargo Udara Prioritas', 'desc' => 'Koridor internasional bersertifikat IATA CEIV Pharma.', 'icon' => 'plane'],
            ['title' => 'Kriogenik Laut & Hub', 'desc' => 'Kontainer LN2 -196°C untuk pengiriman antar benua.', 'icon' => 'ship'],
        ];

        return View::make('landing', compact('fxData', 'weather', 'globalNews', 'transport'));
    }
}
