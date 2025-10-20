@extends('layouts.app')
@section("title","show post")
@section("content")
<div class="container mt-5">
    <h2>{{ $post->title }}</h2>
    <div class="card">
        <div class="card-body">
            <p class="card-text"><strong>Slug:</strong> {{ $post->slug }}</p>
            <p class="card-text"><strong>Content:</strong> {{ $post->content }}</p>
            <p class="card-text"><strong>Active:</strong> {{ $post->is_active ? 'Yes' : 'No' }}</p>
            <p class="card-text"><strong>Published:</strong> {{ $post->is_published ? 'Yes' : 'No' }}</p>
            <a href="{{ route('posts.edit', $post->id) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('posts.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
@endsection