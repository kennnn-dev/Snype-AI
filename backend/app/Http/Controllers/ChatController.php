<?php

namespace App\Http\Controllers;

use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ChatController extends Controller
{
    public function index()
    {
        return Chat::orderBy('created_at')->get();
    }

    public function send(Request $request)
    {
        $request->validate(['message' => 'required|string']);

        Chat::create(['role' => 'user', 'content' => $request->message]);

        $history = Chat::orderBy('created_at')
            ->get()
            ->map(fn($c) => ['role' => $c->role, 'content' => $c->content])
            ->toArray();

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . env('GROQ_API_KEY'),
            'Content-Type'  => 'application/json',
        ])->post('https://api.groq.com/openai/v1/chat/completions', [
            'model' => 'llama-3.3-70b-versatile',
            'messages' => $history,
        ]);

        $json = $response->json();

        // Handle API errors gracefully
        if (isset($json['error'])) {
            return response()->json([
                'error' => $json['error']['message']
            ], 422);
        }

        $aiText = $json['choices'][0]['message']['content'] ?? 'No response received.';

        $chat = Chat::create(['role' => 'assistant', 'content' => $aiText]);

        return response()->json($chat);
    }

    public function clear()
    {
        Chat::truncate();
        return response()->json(['status' => 'cleared']);
    }
}
