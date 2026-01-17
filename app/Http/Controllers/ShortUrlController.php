<?php

namespace App\Http\Controllers;

use App\Models\ShortUrl;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ShortUrlController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $shortUrls = [];

        if ($user->isSuperAdmin()) {
            $shortUrls = ShortUrl::with(['user', 'company'])->latest()->paginate(20);
        } elseif ($user->isAdmin()) {
            $shortUrls = ShortUrl::where('company_id', $user->company_id)->latest()->paginate(20);
        } else {
            $shortUrls = $user->shortUrls()->latest()->paginate(20);
        }

        return view('short-urls.index', compact('shortUrls'));
    }

    public function create()
    {
        if (Auth::user()->isSuperAdmin()) {
            return redirect()->route('dashboard')->with('error', 'SuperAdmin cannot create short URLs.');
        }

        return view('short-urls.create');
    }

    public function store(Request $request)
    {
        if (Auth::user()->isSuperAdmin()) {
            return redirect()->route('dashboard')->with('error', 'SuperAdmin cannot create short URLs.');
        }

        $request->validate([
            'original_url' => 'required|url',
        ]);

        $shortUrl = ShortUrl::create([
            'original_url' => $request->original_url,
            'short_code' => Str::random(6),
            'user_id' => Auth::id(),
            'company_id' => Auth::user()->company_id,
        ]);

        return redirect()->route('short-urls.index')->with('success', 'Short URL created successfully!');
    }

    public function show($code)
    {
        $shortUrl = ShortUrl::where('short_code', $code)->firstOrFail();
        $shortUrl->increment('clicks');

        return redirect($shortUrl->original_url);
    }

    public function edit(ShortUrl $shortUrl)
    {
        $this->authorize('update', $shortUrl);
        return view('short-urls.edit', compact('shortUrl'));
    }

    public function update(Request $request, ShortUrl $shortUrl)
    {
        $this->authorize('update', $shortUrl);

        $request->validate([
            'original_url' => 'required|url',
            'expires_at' => 'nullable|date|after:now',
            'is_active' => 'nullable|boolean',
        ]);

        $shortUrl->update([
            'original_url' => $request->original_url,
            'expires_at' => $request->expires_at,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return redirect()->route('short-urls.index')->with('success', 'Short URL updated successfully!');
    }

    public function destroy(ShortUrl $shortUrl)
    {
        $this->authorize('delete', $shortUrl);
        $shortUrl->delete();

        return redirect()->route('short-urls.index')->with('success', 'Short URL deleted successfully!');
    }
}
