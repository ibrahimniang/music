<?php

namespace App\Http\Controllers\Api;
use App\Models\Song;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Code;

class CodeController extends Controller
{

public function verify(Request $request)
{
    $request->validate([
        'code' => 'required|string',
        'device_id' => 'required|string',
    ]);

    $code = Code::where('code', $request->code)->first();

    if (!$code) {
        return response()->json(['message' => 'Code invalide.'], 404);
    }

    if ($code->used && $code->device_id !== $request->device_id) {
        return response()->json(['message' => 'Code déjà utilisé sur un autre appareil.'], 403);
    }

    if (!$code->used) {
        $code->used = true;
        $code->device_id = $request->device_id;
        $code->save();
    }

    // 🔽 récupérer toutes les chansons depuis la BDD
    $songs = Song::all()->map(function ($song) {
        return [
            'title' => $song->title,
            'url' => url('storage/songs/' . $song->filename),
        ];
    });

    return response()->json([
        'message' => 'Code valide',
        'songs' => $songs
    ]);
}


    // store
    public function store(Request $request)
{
    $request->validate([
        'code' => 'required|string|unique:codes,code',
    ]);

    $code = \App\Models\Code::create([
        'code' => $request->code,
        'used' => false,
        'device_id' => null,
    ]);

    return response()->json([
        'message' => 'Code créé avec succès',
        'code' => $code,
    ], 201);
}

}
