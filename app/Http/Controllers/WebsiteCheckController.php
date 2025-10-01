<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class WebsiteCheckController extends Controller
{
    public function check(Request $request)
    {
        $url = $request->input('url');

        // Ensure the URL has scheme
        if (!preg_match('/^https?:\/\//i', $url)) {
            $url = 'http://' . $url;
        }

        if (!filter_var($url, FILTER_VALIDATE_URL)) {
            return response()->json(['valid' => false, 'message' => 'Invalid URL format.']);
        }

        try {
            $response = Http::timeout(5)->get($url);
            return response()->json([
                'valid' => $response->successful(),
                'status' => $response->status(),
                'message' => $response->successful() ? 'Website is reachable.' : 'Website returned an error.'
            ]);
        } catch (\Exception $e) {
            return response()->json(['valid' => false, 'message' => 'Error reaching website: ' . $e->getMessage()]);
        }
    }
}
