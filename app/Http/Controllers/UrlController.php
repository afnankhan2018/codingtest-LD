<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Url;
use Illuminate\Support\Str;

class UrlController extends Controller
{
    public function shorten(Request $request)
    {
        $request->validate([
            'original_url' => 'required|url'
        ]);

        $existing = Url::where('original_url', $request->original_url)
                        ->where('user_id', $request->user()->id)
                        ->first();

        if ($existing) {
            return response()->json([
                'message' => 'URL already shortened',
                'short_code' => $existing->short_code
            ], 200);
        }

        $shortCode = Str::random(6);

        $url = Url::create([
            'user_id' => $request->user()->id,
            'original_url' => $request->original_url,
            'short_code' => $shortCode
        ]);

        return response()->json([
            'message' => 'URL shortened successfully',
            'short_code' => $shortCode
        ], 201);
    }

    public function redirect($shortCode)
    {
        $url = Url::where('short_code', $shortCode)->first();

        if (!$url) {
            return response()->json(['message' => 'Short URL not found'], 404);
        }

        return redirect($url->original_url);
    }
}
