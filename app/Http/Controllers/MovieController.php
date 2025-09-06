<?php
namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class MovieController extends Controller
{
    public function __construct()
    {
        // only guests can view index/show
        $this->middleware('auth')->except(['index','show']);
    }

    public function index(Request $request)
{
    $query = Movie::query();

    // Search by title
    if ($request->has('search') && $request->search) {
        $query->where('title', 'like', '%' . $request->search . '%');
    }

    // Filter by genre
    if ($request->has('genre') && $request->genre) {
        $query->where('genre', $request->genre);
    }

    // Filter by year
    if ($request->has('year') && $request->year) {
        $query->where('release_year', $request->year);
    }

    $movies = $query->latest()->paginate(8)->withQueryString();

    // Pass unique genres and years for filters
    $genres = Movie::select('genre')->distinct()->pluck('genre')->filter();
    $years = Movie::select('release_year')->distinct()->pluck('release_year')->filter();

    return view('movies.index', compact('movies', 'genres', 'years'));
}

    public function create()
    {
        return view('movies.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'genre' => 'nullable|string|max:100',
            'release_year' => 'nullable|digits:4|integer',
            'director' => 'nullable|string|max:255',
            'duration' => 'nullable|integer',
            'rating' => 'nullable|numeric|min:0|max:10',
            'poster' => 'nullable|image|max:2048',
        ]);

        // handle poster upload
        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters','public');
        }

        // create a unique slug
        $slug = Str::slug($data['title']);
        $original = $slug;
        $i = 1;
        while (Movie::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $i++;
        }
        $data['slug'] = $slug;

        $data['user_id'] = auth()->id();

        $movie = Movie::create($data);

        return redirect()->route('movies.show', $movie->slug)
                         ->with('success', 'Movie created.');
    }

    public function show($slug)
    {
        $movie = Movie::where('slug', $slug)->with('comments.user')->firstOrFail();
        return view('movies.show', compact('movie'));
    }

    public function edit(Movie $movie)
    {
        // only owner can edit
        if (auth()->id() !== $movie->user_id) abort(403);
        return view('movies.edit', compact('movie'));
    }

    public function update(Request $request, Movie $movie)
    {
        if (auth()->id() !== $movie->user_id) abort(403);

        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'genre' => 'nullable|string|max:100',
            'release_year' => 'nullable|digits:4|integer',
            'director' => 'nullable|string|max:255',
            'duration' => 'nullable|integer',
            'rating' => 'nullable|numeric|min:0|max:10',
            'poster' => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('poster')) {
            $data['poster'] = $request->file('poster')->store('posters','public');
        }

        // update slug only if title changed
        if ($movie->title !== $data['title']) {
            $slug = Str::slug($data['title']);
            $original = $slug;
            $i = 1;
            while (Movie::where('slug', $slug)->where('id','!=',$movie->id)->exists()) {
                $slug = $original . '-' . $i++;
            }
            $data['slug'] = $slug;
        }

        $movie->update($data);

        return redirect()->route('movies.show', $movie->slug)->with('success','Movie updated.');
    }

    public function destroy(Movie $movie)
    {
        if (auth()->id() !== $movie->user_id) abort(403);
        $movie->delete();
        return redirect()->route('movies.index')->with('success','Movie deleted.');
    }
}
