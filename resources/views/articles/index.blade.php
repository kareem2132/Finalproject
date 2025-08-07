@extends('layouts.app')

@section('title', 'Articles')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 mb-0">Articles</h1>
        <a href="{{ route('articles.create') }}" class="btn btn-primary create-btn">
            Create Article
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert" style="color: #000;">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row">
        @forelse($articles as $article)
            <div class="col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm" style="background-color: #fff; color: #000;">
                    <div class="card-body">
                        <h5 class="card-title">{{ $article->title }}</h5>
                        <p class="card-text">{{ $article->body }}</p>
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                By {{ $article->user->name }} with email {{ $article->user->email }}
                            </small>
                            <div class="btn-group" role="group">
                                <a href="{{ route('articles.show', $article->id) }}" class="btn btn-sm btn-outline-primary">View</a>
                                <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-sm btn-outline-secondary">Edit</a>
                                <form action="{{ route('articles.destroy', $article->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <h3 class="mt-3">No Articles Yet</h3>
                    <p class="text-muted">Be the first to create an article!</p>
                    <a href="{{ route('articles.create') }}" class="btn btn-primary">
                        Create Your First Article
                    </a>
                </div>
            </div>
        @endforelse
    </div>
</div>

<style>
    .create-btn {
        position: absolute;
        top: 80px;
        right: 20px;
    }
    .card {
        background-color: #fff;
        color: #000;
    }
    body {
        background-color: #1a1a1a;
        color: #fff;
    }
    .container {
        background-color: #1a1a1a;
    }
    .alert-success {
        background-color: #d4edda;
        color: #155724;
    }
</style>
@endsection