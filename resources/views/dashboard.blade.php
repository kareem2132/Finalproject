@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-center align-items-center" style="height: 80vh;">
    <a href="{{ route('articles.create') }}" class="btn btn-primary btn-lg">
        Create Article
    </a>
</div>
@endsection
