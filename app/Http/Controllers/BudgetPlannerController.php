<?php

namespace App\Http\Controllers;

use App\Models\Venue;
use App\Models\Vendor;
use Illuminate\Http\Request;

class BudgetPlannerController extends Controller
{
    // Standard event budget split (percentages)
    private $split = [
        'venue'        => ['label' => 'Venue',                  'percent' => 40, 'icon' => 'bi-building',      'color' => '#0d6efd'],
        'catering'     => ['label' => 'Catering',                'percent' => 25, 'icon' => 'bi-egg-fried',     'color' => '#198754'],
        'decoration'   => ['label' => 'Decoration',               'percent' => 15, 'icon' => 'bi-flower1',      'color' => '#e94560'],
        'photography'  => ['label' => 'Photography & Videography','percent' => 10, 'icon' => 'bi-camera-fill',  'color' => '#6f42c1'],
        'entertainment'=> ['label' => 'Entertainment & Sound',    'percent' => 5,  'icon' => 'bi-music-note-beamed', 'color' => '#f5a623'],
        'misc'         => ['label' => 'Miscellaneous / Buffer',   'percent' => 5,  'icon' => 'bi-shield-check',  'color' => '#6c757d'],
    ];

    public function index()
    {
        return view('budget-planner.index', ['split' => $this->split, 'result' => null]);
    }

    public function calculate(Request $request)
    {
        $request->validate([
            'budget' => 'required|numeric|min:1000',
            'guests' => 'required|integer|min:1',
        ]);

        $budget = (float) $request->budget;
        $guests = (int) $request->guests;

        $breakdown = [];
        foreach ($this->split as $key => $item) {
            $breakdown[$key] = array_merge($item, [
                'amount' => round($budget * $item['percent'] / 100),
            ]);
        }

        $perGuest = round($budget / $guests);

        // Suggest venues that fit the venue sub-budget & guest count
        $suggestedVenues = Venue::where('status', 'approved')
                                 ->where('max_capacity', '>=', $guests)
                                 ->where('price_per_day', '<=', $breakdown['venue']['amount'])
                                 ->orderBy('price_per_day', 'desc')
                                 ->take(3)
                                 ->get();

        // Suggest vendors (catering + decoration) that fit their sub-budgets
        $suggestedCatering = Vendor::where('status', 'approved')
                                   ->where('category', 'Catering')
                                   ->where('price_from', '<=', $breakdown['catering']['amount'])
                                   ->orderBy('rating', 'desc')
                                   ->take(2)
                                   ->get();

        $suggestedDecor = Vendor::where('status', 'approved')
                                ->where('category', 'Decoration')
                                ->where('price_from', '<=', $breakdown['decoration']['amount'])
                                ->orderBy('rating', 'desc')
                                ->take(2)
                                ->get();

        $result = compact('budget', 'guests', 'breakdown', 'perGuest', 'suggestedVenues', 'suggestedCatering', 'suggestedDecor');

        return view('budget-planner.index', ['split' => $this->split, 'result' => $result]);
    }
}
