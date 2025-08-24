@extends('layouts.app')

@section('title', 'Home')

@section('content')
<h1>Blog Posts</h1>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@foreach($posts as $post)
    <div class="card mb-3">
        <div class="card-body">
            <h5 class="card-title">{{ $post->title }}</h5>
            <p class="card-text">Category: <span class="badge bg-secondary">{{ $post->category }}</span></p>

            @if($post->featured)
                <span class="badge bg-success">Featured</span>
            @endif

            @switch($post->category)
                @case('News')
                    <p class="text-primary">Latest news update!</p>
                    @break
                @case('Tech')
                    <p class="text-info">Tech news here!</p>
                    @break
                @default
                    <p class="text-muted">Other posts</p>
            @endswitch

            @can('update', $post)
                <a href="#" class="btn btn-sm btn-warning">Edit</a>
            @else
                <a href="#" class="btn btn-secondary btn-sm disabled">Edit (No Permission)</a>
            @endcan
        </div>
    </div>
@endforeach
@endsection
