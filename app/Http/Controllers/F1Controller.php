<?php

namespace App\Http\Controllers;

use App\Services\F1Service; 
use Illuminate\Http\Request;

class F1Controller extends Controller {
    protected $f1Service;

    public function __construct(F1Service $f1Service) {
        $this->f1Service = $f1Service;
    }

    public function index() {
        try {
            // Mengambil 3 data sekaligus dari Service
            $races = $this->f1Service->getSchedule();
            $standings = $this->f1Service->getStandings();
            $constructors = $this->f1Service->getConstructorStandings(); // Tambahan ini

            // Mengirimkan ketiga data tersebut ke view 'welcome'
            return view('welcome', compact('races', 'standings', 'constructors'));
        } catch (\Exception $e) {
            return view('welcome', [
                'races' => [], 
                'standings' => [], 
                'constructors' => [], // Pastikan ini ada di catch juga
                'error' => "Gagal mengambil data: " . $e->getMessage()
            ]);
        }
    }
}