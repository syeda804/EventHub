<?php

namespace App\Http\Controllers;

use App\Models\AiPlan;
use App\Models\Venue;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AiPlannerController extends Controller
{
    public function index()
    {
        $plans = AiPlan::where('user_id', auth()->id())->latest()->get();

        $recommendations = null;
        if ($plans->isNotEmpty()) {
            $recommendations = $this->buildRecommendations($plans->first());
        }

        return view('ai-planner.index', compact('plans', 'recommendations'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'event_type' => 'required',
            'city'       => 'required',
            'venue_type' => 'required|in:Indoor,Outdoor',
            'theme'      => 'required|string|max:255',
            'budget'     => 'required|numeric|min:1000',
            'guests'     => 'required|integer|min:1',
            'event_date' => 'required|date|after:today',
        ]);

        $prompt = "You are an expert event planner and designer in Pakistan. Create a detailed event plan:

Event Type: {$request->event_type}
Venue Type Preference: {$request->venue_type}
Design Theme / Vibe: {$request->theme}
City: {$request->city}
Budget: Rs {$request->budget}
Number of Guests: {$request->guests}
Event Date: {$request->event_date}

Provide a structured plan with:
1. Design Concept (describe the visual theme, colors, decor style based on '{$request->theme}' in 3-4 sentences)
2. Recommended Venue Type ({$request->venue_type}) and setup ideas
3. Catering (per person cost, total)
4. Decoration (estimated cost, matching the theme)
5. Photography/Videography (estimated cost)
6. Sound System (estimated cost)
7. Miscellaneous (estimated cost)
8. Total Cost Breakdown
9. 3 Pro Tips for this event

Format it clearly with costs in Pakistani Rupees. Keep it practical and within budget.";

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('GROQ_API_KEY'),
            'Content-Type'  => 'application/json',
        ])->post('https://api.groq.com/openai/v1/chat/completions', [
            'model'    => 'llama-3.3-70b-versatile',
            'messages' => [
                ['role' => 'user', 'content' => $prompt]
            ],
            'max_tokens'  => 1000,
            'temperature' => 0.7,
        ]);

        $aiResponse = 'Could not generate plan. Please try again.';

        if ($response->successful()) {
            $aiResponse = $response->json()['choices'][0]['message']['content'];
        }

        // Design image preview feature removed — kept as text-only AI plan.

        $plan = AiPlan::create([
            'user_id'      => auth()->id(),
            'event_type'   => $request->event_type,
            'city'         => $request->city,
            'venue_type'   => $request->venue_type,
            'theme'        => $request->theme,
            'budget'       => $request->budget,
            'guests'       => $request->guests,
            'event_date'   => $request->event_date,
            'ai_response'  => $aiResponse,
        ]);

        return redirect()->route('ai.planner')
                         ->with('success', 'AI Plan generated!')
                         ->with('plan', $plan);
    }

    // Smart Budget Optimizer: allocates the plan's budget across categories and
    // matches real, currently-listed venues/vendors that fit each slice —
    // not just an AI-estimated number, but actual bookable options.
    private function buildRecommendations(AiPlan $plan): array
    {
        $shares = [
            'venue'       => 0.40,
            'Catering'    => 0.30,
            'Decoration'  => 0.15,
            'Photography' => 0.10,
            'Sound'       => 0.05,
        ];

        $venue = null;
        if ($plan->venue_type) {
            $venue = Venue::where('status', 'approved')
                ->where('city', $plan->city)
                ->where('venue_type', $plan->venue_type)
                ->where('max_capacity', '>=', $plan->guests)
                ->where('price_per_day', '<=', $plan->budget * $shares['venue'])
                ->orderByDesc('rating')
                ->first();
        }

        $vendors = [];
        foreach (['Catering', 'Decoration', 'Photography', 'Sound'] as $category) {
            $vendors[$category] = Vendor::where('status', 'approved')
                ->where('category', $category)
                ->where(function ($q) use ($plan) {
                    $q->where('city', $plan->city)
                      ->orWhere('location', 'like', '%' . $plan->city . '%');
                })
                ->where('price_from', '<=', $plan->budget * $shares[$category])
                ->orderByDesc('rating')
                ->first();
        }

        return ['venue' => $venue, 'vendors' => $vendors, 'shares' => $shares];
    }
}