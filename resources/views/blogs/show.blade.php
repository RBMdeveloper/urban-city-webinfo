@extends('layout.layout')

@section('content')
<div class="container">
    <h1>{{ $blog->title }}</h1>
    <img src="{{ asset('storage/blogs/'.$blog->image) }}" class="img-fluid mb-3">
    <p class="text-muted">{{ $blog->description }}</p>
    <div>{!! nl2br(e($blog->content)) !!}</div>
</div>
@endsection
