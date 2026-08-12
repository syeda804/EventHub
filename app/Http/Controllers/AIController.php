<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AIController extends Controller
{
    private $apiKey;
    private $apiUrl = 'https://api.groq.com/openai/v1/chat/completions';
   private $model = 'llama-3.3-70b-versatile';

    public function __construct()
    {
        $this->apiKey = env('GROQ_API_KEY');
    }

  public function generateDescription(Request $request)
{
    $request->validate([
        'title'    => 'required',
        'category' => 'required',
        'venue'    => 'required',
        'date'     => 'required',
    ]);

    $prompt = "Write a professional and attractive event description for the following event:

Event Title: {$request->title}
Category: {$request->category}
Venue: {$request->venue}
Date: {$request->date}

Write 3-4 sentences. Make it exciting, professional and persuasive to encourage people to buy tickets. Do not include any headings or bullet points — just a clean paragraph.";

    $response = \Illuminate\Support\Facades\Http::withHeaders([
        'Authorization' => 'Bearer ' . env('GROQ_API_KEY'),
        'Content-Type'  => 'application/json',
    ])->post('https://api.groq.com/openai/v1/chat/completions', [
        'model'       => 'llama-3.3-70b-versatile',
        'messages'    => [
            ['role' => 'user', 'content' => $prompt]
        ],
        'max_tokens'  => 300,
        'temperature' => 0.8,
    ]);

    if ($response->successful()) {
        $description = $response->json()['choices'][0]['message']['content'];
        return response()->json(['success' => true, 'description' => trim($description)]);
    }

    return response()->json(['success' => false, 'description' => 'Could not generate. Try again!']);
}

    // AI Chatbot
  public function chatbot(Request $request)
{
    $request->validate([
        'message' => 'required|string|max:500',
    ]);

    // Database se events fetch karo
    $events = \App\Models\Event::where('status', 'approved')
                               ->where('event_date', '>=', today())
                               ->with('organizer')
                               ->get()
                               ->map(function($e) {
                                   return "- {$e->title} | Venue: {$e->venue} | Date: {$e->event_date} | Price: " . ($e->ticket_price == 0 ? 'FREE' : 'Rs. ' . $e->ticket_price) . " | Category: {$e->category}";
                               })->implode("\n");

    $systemPrompt = "You are EventHub's helpful assistant for Pakistan's event platform.

CURRENT UPCOMING EVENTS IN DATABASE:
{$events}

INSTRUCTIONS:
- When asked about events in a city, filter from the list above and show them
- When asked about prices, show exact prices from the database
- Always respond in the same language the user uses (Urdu/Roman Urdu/English)
- Be helpful, friendly and specific with event details
- If no events found for a city, say so honestly
- Keep answers concise and informative";

    $response = Http::withHeaders([
        'Authorization' => 'Bearer ' . env('GROQ_API_KEY'),
        'Content-Type'  => 'application/json',
    ])->post('https://api.groq.com/openai/v1/chat/completions', [
        'model'    => 'llama-3.3-70b-versatile',
        'messages' => [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user',   'content' => $request->message]
        ],
        'max_tokens'  => 400,
        'temperature' => 0.5,
    ]);

    if ($response->successful()) {
        $reply = $response->json()['choices'][0]['message']['content'];
        return response()->json(['success' => true, 'reply' => trim($reply)]);
    }

    return response()->json(['success' => false, 'reply' => 'Sorry, try again!']);
}
}