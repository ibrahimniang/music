<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Song;

class SongController extends Controller
{
    public function index()
    {
        $songs = Song::all()->map(function ($song) {
            return [
                'title' => $song->title,
                'url' => $song->filename, // contient le lien direct Google Drive
            ];
        });

        return response()->json($songs);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'filename' => 'required|url',
        ]);

        $song = Song::create([
            'title' => $request->title,
            'filename' => $request->filename,
        ]);

        return response()->json($song, 201);
    }
}
