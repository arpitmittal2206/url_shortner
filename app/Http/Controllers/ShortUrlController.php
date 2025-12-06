<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ShortUrl;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class ShortUrlController extends Controller
{
    // Store the URL and generate short code
    public function store(Request $request)
    {
        $request->validate([
            'original_url' => 'required|url'
        ]);

        // Generate unique short code
        $shortCode = Str::random(6);

        // Create the record
        $short = ShortUrl::create([
            'user_id' => Auth::id(),
            'original_url' => $request->original_url,
            'short_code' => $shortCode,
        ]);

        return back()->with('success', 'Short URL created: ' . url($shortCode));
    }

    // Redirect to original URL
    public function redirect($code)
    {
        $shortUrl = ShortUrl::where('short_code', $code)->first();

        if (!$shortUrl) {
            abort(404, "Short URL not found");
        }

        return redirect()->away($shortUrl->original_url);
    }
}
