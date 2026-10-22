<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FoodCourtAIController extends Controller
{
    public function viewChat()
    {
        return view('admin.ai.chat');
    }

    public function chat(Request $request)
    {
        $question = $request->input('question');

        if (!$question) {
            return response()->json(['response' => 'Silakan ajukan pertanyaan.'], 400);
        }

        // Gunakan engine AI Gemini 3.8 Flash dari PublicChatbotController
        $botController = new PublicChatbotController();
        $botResponse = $botController->ask($request);
        $data = $botResponse->getData(true);

        $replyText = $data['reply'] ?? 'Maaf, belum dapat merespons saat ini.';

        return response()->json([
            'response' => $replyText,
            'source' => $data['source'] ?? 'ai',
            'suggestions' => $data['suggestions'] ?? [],
        ]);
    }
}
