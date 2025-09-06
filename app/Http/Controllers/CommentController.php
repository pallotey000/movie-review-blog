<?php
namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Movie;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, $movieId)
    {
        $movie = Movie::findOrFail($movieId);

        $data = $request->validate([
            'name' => 'nullable|string|max:255',
            'body' => 'required|string',
            'rating' => 'nullable|integer|min:1|max:10',
        ]);

        $data['movie_id'] = $movie->id;
        $data['user_id'] = auth()->id();

        Comment::create($data);

        // optionally update aggregate rating on movie
        if (!empty($data['rating'])) {
            $avg = $movie->comments()->avg('rating');
            $movie->rating = round($avg, 1);
            $movie->save();
        }

        return back()->with('success','Review posted.');
    }
}
