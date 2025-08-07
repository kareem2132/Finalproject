@extends('layouts.app')

@section('title', $article->title)

@section('content')
<div class="container py-4">
    <div class="card shadow-sm" style="background-color: #fff; color: #000;">
        <div class="card-body">
            <h2 class="card-title">{{ $article->title }}</h2>
            <p class="card-text mt-3">{{ $article->body }}</p>
            <p class="text-muted mt-4">By {{ $article->user->name }} ({{ $article->user->email }})</p>
            <a href="{{ route('articles.index') }}" class="btn btn-secondary mt-3">← Back to Articles</a>
        </div>
    </div>
</div>
@endsection