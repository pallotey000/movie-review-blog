@extends('layouts.app')
@section('content')
<h1>Add Movie</h1>
<form action="{{ route('movies.store') }}" method="POST" enctype="multipart/form-data">
  @csrf
  <div class="mb-3"><label>Title</label><input name="title" value="{{ old('title') }}" class="form-control" required></div>
  <div class="mb-3"><label>Description</label><textarea name="description" class="form-control">{{ old('description') }}</textarea></div>
  <div class="mb-3"><label>Genre</label><input name="genre" value="{{ old('genre') }}" class="form-control"></div>
  <div class="mb-3"><label>Release Year</label><input name="release_year" value="{{ old('release_year') }}" class="form-control"></div>
  <div class="mb-3"><label>Director</label><input name="director" value="{{ old('director') }}" class="form-control"></div>
  <div class="mb-3"><label>Duration (minutes)</label><input name="duration" value="{{ old('duration') }}" class="form-control" type="number"></div>
  <div class="mb-3"><label>Poster (image)</label><input name="poster" class="form-control" type="file"></div>
  <button class="btn btn-success">Publish Movie</button>
</form>
@endsection
