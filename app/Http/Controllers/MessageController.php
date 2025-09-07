<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use App\Services\SpotifyService;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $query = Message::query();

        if ($request->has('search')) {
            $query->where('to_name', 'like', '%' . $request->search . '%');
        }

        $messages = $query->latest()->get();
        return view('messages.index', compact('messages'));
    }

    public function create()
    {
        return view('messages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'to_name' => 'required|string|max:255',
            'message_body' => 'required|string',
            'spotify_track_id' => 'nullable|string',
        ]);

        Message::create($request->only('to_name', 'message_body', 'spotify_track_id'));

        return redirect()->route('messages.index')->with('success', 'Message created!');
    }

    public function searchSpotify(Request $request, SpotifyService $spotifyService)
    {
        $query = $request->input('query');
        if (!$query) {
            return response()->json([]);
        }

        $results = $spotifyService->searchTracks($query);

        $tracks = collect($results['tracks']['items'] ?? [])->map(function ($track) {
            return [
                'id' => $track['id'],
                'name' => $track['name'],
                'artist' => collect($track['artists'])->pluck('name')->implode(', '),
                'album_cover' => $track['album']['images'][0]['url'] ?? null,
            ];
        });

        return response()->json($tracks);
    }
}
