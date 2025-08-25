@extends('layout.layout')


@section('content')

<h2>Gallery</h2>

<div style="display:flex; flex-wrap:wrap; gap:15px;">
    @foreach($images as $img)
        <div>
            <img src="{{ asset('storage/gallery/'.$img->folder.'/'.$img->filename) }}" 
                 alt="{{ $img->original_name }}" width="200">
            {{-- <p>{{ $img->folder }}</p> --}}
        </div>
    @endforeach
</div>
    
@endsection