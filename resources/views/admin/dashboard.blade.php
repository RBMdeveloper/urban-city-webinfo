@extends('layout.layout')

@section('content')

<h2>Welcome, {{ auth()->user()->name }}</h2>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Logout</button>
    </form>

    <hr>
    <h2>Gallery System</h2>
    <a href="{{route('gallery.index')}}">Uplaod gallery images</a>

     <hr>
     <h2>Here you can controll your Blogs</h2>
     <a href="{{route('blogs.index')}}">All Blogs</a>
    
     <hr>
     <h2>View All service request user data</h2>
     <a href="{{route('admin.estimates.index')}}">View Details</a>
@endsection