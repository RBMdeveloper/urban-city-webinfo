@extends('layout.layout')

@section('content')
<h2>Gallery Admin</h2>

@if(session('success'))
    <p style="color:green;">{{ session('success') }}</p>
@endif

<form action="{{ route('gallery.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>Folder (Category):</label>
    <input type="text" name="folder" required placeholder="e.g. nature">
    <br>
    <label>Image:</label>
    <input type="file" name="image" required>
    <br>
    <button type="submit">Upload</button>
</form>

<hr>

<h3>Uploaded Images</h3>
<ul>
@foreach($images as $img)
    <li>
        <img src="{{ asset('storage/gallery/'.$img->folder.'/'.$img->filename) }}" width="120">
        <p>{{ $img->original_name }} (Folder: {{ $img->folder }})</p>
        <form action="{{ route('gallery.destroy', $img) }}" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit">Delete</button>
        </form>
    </li>
@endforeach
</ul>
@endsection
