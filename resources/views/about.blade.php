@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h1 class="fw-bold mb-4">About 🎬 MovieBlog</h1>
            <p class="lead text-muted">
                Welcome to <strong>MovieBlog</strong> — your hub for exploring movies, sharing reviews, and discovering recommendations.  
                Whether you are a casual viewer or a hardcore cinephile, MovieBlog is built for you.
            </p>
            <p>
                We bring you fresh content, professional design, and community-driven movie reviews, making it easy to stay updated on the best films across genres.
            </p>
            <a href="{{ route('movies.index') }}" class="btn btn-primary mt-3">Browse Movies</a>
        </div>
        <div class="col-md-6 text-center">
            <img src="https://cdn-icons-png.flaticon.com/512/2798/2798007.png" 
                 alt="Movies" class="img-fluid" style="max-width: 350px;">
        </div>
    </div>
</div>
@endsection
