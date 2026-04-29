<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Client\ConnectionException;
use App\Models\ChatMessage;

class GeminiController extends Controller
{
    public function index()
    {
        $messages = ChatMessage::orderBy('created_at', 'asc')->get();
        return view('chat', compact('messages'));
    }

    public function chat(Request $request)
    {
        $request->validate([
            'message' => 'required|string'
        ]);

        ChatMessage::create([
            'user_id' => Auth::id(),
            'sender' => 'user',
            'message' => $request->message,
        ]);

        try {
            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'X-goog-api-key' => env('GEMINI_API_KEY'),
            ])->timeout(60)->post(
                'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent',
                [
                    'contents' => [
                        [
                            'parts' => [
                                [
                                    'text' => $request->message
                                ]
                            ]
                        ]
                    ]
                ]
            );
        } catch (ConnectionException $e) {
            ChatMessage::create([
                'user_id' => Auth::id(),
                'sender' => 'bot',
                'message' => 'Le chatbot prend trop de temps pour répondre. Réessayez après quelques instants.',
            ]);

            return redirect()->route('chat.index');
        }

        if (!$response->successful()) {
            $messageErreur = 'Le chatbot est temporairement indisponible. Réessayez dans quelques instants.';

            if ($response->status() == 429) {
                $messageErreur = 'Quota Gemini dépassé. Vérifiez votre clé API ou la facturation.';
            } elseif ($response->status() == 503) {
                $messageErreur = 'Gemini est saturé maintenant. Réessayez après quelques minutes.';
            } elseif ($response->status() == 404) {
                $messageErreur = 'Le modèle Gemini demandé est introuvable.';
            } elseif ($response->status() == 400) {
                $messageErreur = 'Clé API invalide ou expirée. Créez une nouvelle clé Gemini.';
            }

            ChatMessage::create([
                'user_id' => Auth::id(),
                'sender' => 'bot',
                'message' => $messageErreur,
            ]);

            return redirect()->route('chat.index');
        }

        $data = $response->json();

        $reply = $data['candidates'][0]['content']['parts'][0]['text'] ?? 'Pas de réponse IA.';

        ChatMessage::create([
            'user_id' => Auth::id(),
            'sender' => 'bot',
            'message' => $reply,
        ]);

        return redirect()->route('chat.index');
    }
}