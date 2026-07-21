<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FoodCourtAIController extends Controller
{
    private $pythonAIApiUrl = 'http://127.0.0.1:5000/api/ask';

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

        try {
            $response = Http::timeout(15)->post($this->pythonAIApiUrl, [
                'question' => $question
            ]);

            if ($response->successful()) {
                $aiResponse = $response->json()['response'];
            } else {
                $aiResponse = 'Terjadi kesalahan saat menghubungi AI.';
            }
        } catch (\Exception $e) {
            $aiResponse = 'Tidak dapat menghubungi AI server: ' . $e->getMessage();
        }

        return response()->json(['response' => $aiResponse]);
    }
}
