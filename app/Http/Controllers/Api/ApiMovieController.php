<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Movie;
use Illuminate\Http\Request;

class ApiMovieController extends Controller
{
    // Show all movies
    public function index()
    {
        $movies = Movie::latest()->paginate(10);
        return response()->json($movies);
    }

    // Store a new movie
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'poster' => 'nullable|string',
        ]);

        $movie = Movie::create($request->all());

        return response()->json([
            'message' => 'Movie created successfully!',
            'movie'   => $movie ], 201);
    }

    
    public function show($id)
    {
        $movie = Movie::where('id', $id)->first();

        if (!$movie) {
            return response()->json(['error' => 'Movie not found'], 404);
        }

        return response()->json($movie);
    }

    
    public function update(Request $request, $id)
    {
        $movie = Movie::find($id);
        return response()->json($movie);
        if (!$movie) {
            return response()->json(['error' => 'Movie not found'], 404);
        }

        $movie->update($request->all());

        return response()->json([
            'message' => 'Movie updated successfully!',
            'movie'   => $movie
        ]);
    }

    
    public function destroy($id)
    {
        $movie = Movie::find($id);

        if (!$movie) {
            return response()->json(['error' => 'Movie not found'], 404);
        }

        $movie->delete();

        return response()->json(['message' => 'Movie deleted successfully!']);
    }
}
