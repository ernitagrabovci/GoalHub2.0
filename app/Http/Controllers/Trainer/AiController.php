<?php

namespace App\Http\Controllers\Trainer;

use App\Http\Controllers\Controller;
use App\Services\DeepSeekService;
use Illuminate\Http\Request;
use Exception;

class AiController extends Controller
{
    public function __construct(private DeepSeekService $deepSeek) {}

    public function test(Request $request)
    {
        $request->validate(['prompt' => 'required|string|max:500']);

        try {
            $response = $this->deepSeek->chat(
                prompt: $request->input('prompt'),
                system: 'You are a football tactics assistant. Answer concisely in the language the user writes in.'
            );

            return response()->json(['success' => true, 'response' => $response]);

        } catch (Exception $e) {
            return response()->json(['success' => false, 'error' => $e->getMessage()], 500);
        }
    }
}
