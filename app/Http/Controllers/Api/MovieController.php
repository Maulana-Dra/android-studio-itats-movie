<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    // 🔹 GET - list movie (mobile)
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => Movie::orderBy('created_at', 'desc')->get()
        ], 200);
    }

    // 🔹 GET - detail movie (mobile)
    public function show($id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'Movie not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $movie
        ], 200);
    }

    // 🔹 POST - create movie (POSTMAN)
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'overview' => 'required',
            'poster_url' => 'required',
            'rating' => 'numeric|min:0|max:10'
        ]);

        $movie = Movie::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Movie created',
            'data' => $movie
        ], 201);
    }

    // 🔹 PUT - update movie (POSTMAN)
    public function update(Request $request, $id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'Movie not found'
            ], 404);
        }

        $movie->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Movie updated',
            'data' => $movie
        ], 200);
    }

    // 🔹 DELETE - delete movie (POSTMAN)
    public function destroy($id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json([
                'success' => false,
                'message' => 'Movie not found'
            ], 404);
        }

        $movie->delete();

        return response()->json([
            'success' => true,
            'message' => 'Movie deleted'
        ], 200);
    }
}

