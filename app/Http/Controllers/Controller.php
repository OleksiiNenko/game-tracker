<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessReport;
use App\Services\WeatherService;

abstract class Controller
{

    public function __construct(
        public readonly WeatherService $weatherService
    )
    {}

    public function get()
    {
        return $this->weatherService;
    }

    public function show()
    {
        $weather = app()->make(WeatherService::class);
        ProcessReport::dispatch(155);
        echo $weather->getWeather();
    }
}
