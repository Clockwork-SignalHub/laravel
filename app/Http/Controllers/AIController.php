<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AIController extends Controller
{

    public function processMessage(Request $request)
    {
        $message = $request->input('message');
        $roomId = $request->input('roomId');

        $response = Http::post(
            env('AI_BACKEND_URL') . '/agent/use',
            [
                'method' => 'process',
                'payload' => [
                    'conversation' => [
                        ['type' => 'text', 'text' => $message]
                    ],
                    'roomId' => $roomId,
                ],
            ]
        );

        return response()->json($response->json());
    }
}

