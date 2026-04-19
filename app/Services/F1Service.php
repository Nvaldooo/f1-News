<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class F1Service {
    protected $baseUrl = 'https://api.jolpi.ca/ergast/f1';

    public function getStandings() {
        try {
            $response = Http::timeout(15)->withoutVerifying()->get("{$this->baseUrl}/current/driverStandings.json");
            return $response->json()['MRData']['StandingsTable']['StandingsLists'][0]['DriverStandings'] ?? [];
        } catch (\Exception $e) { return []; }
    }

    public function getConstructorStandings() {
        try {
            $response = Http::timeout(15)->withoutVerifying()->get("{$this->baseUrl}/current/constructorStandings.json");
            return $response->json()['MRData']['StandingsTable']['StandingsLists'][0]['ConstructorStandings'] ?? [];
        } catch (\Exception $e) { return []; }
    }

    public function getSchedule() {
        try {
            $response = Http::timeout(15)->withoutVerifying()->get("{$this->baseUrl}/current.json");
            return $response->json()['MRData']['RaceTable']['Races'] ?? [];
        } catch (\Exception $e) { return []; }
    }
}