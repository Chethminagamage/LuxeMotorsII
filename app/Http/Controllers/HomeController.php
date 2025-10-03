<?php

namespace App\Http\Controllers;

use App\Models\MongoDB\Product as MongoProduct;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display the landing page
     */
    public function index()
    {
        try {
            // Get featured vehicles from database
            $featuredCars = MongoProduct::getFeaturedVehicles(6);

            // Get luxury brands for navigation
            $luxuryBrands = [
                'Ferrari', 'Lamborghini', 'McLaren', 'Porsche', 
                'Audi', 'BMW', 'Mercedes-Benz', 'Bentley', 'Rolls-Royce'
            ];

            return view('home', compact('featuredCars', 'luxuryBrands'));
        } catch (\Exception $e) {
            \Log::error('Error loading homepage: ' . $e->getMessage());
            
            // Fallback data if database fails
            return view('home', [
                'featuredCars' => collect([]),
                'luxuryBrands' => [
                    'Ferrari', 'Lamborghini', 'McLaren', 'Porsche', 
                    'Audi', 'BMW', 'Mercedes-Benz', 'Bentley', 'Rolls-Royce'
                ]
            ]);
        }
    }
}