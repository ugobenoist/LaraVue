<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Playlist;
use Illuminate\Http\Request;

class PlaylistController extends Controller
{
    public function index(Request $request)
    {
        return $request->user()->playlists()->with('tracks')->get();
    }

    public function show(Request $request, Playlist $playlist)
    {
        abort_unless($playlist->user_id === $request->user()->id, 404);

        return $playlist->load('tracks');
    }
}
