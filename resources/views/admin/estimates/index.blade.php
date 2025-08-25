@extends('layout.layout')

@section('content')
<div class="container">
    <h1>Service Requests</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Main Service</th>
                <th>Sub Service</th>
                <th>Name</th>
                <th>Phone</th>
                <th>Submitted At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @forelse($estimates as $estimate)
            <tr>
                <td>{{ $estimate->main_service }}</td>
                <td>{{ $estimate->sub_service }}</td>
                <td>{{ $estimate->name }}</td>
                <td>{{ $estimate->phone }}</td>
                <td>{{ $estimate->created_at->format('d M Y H:i') }}</td>
                <td>
                    <form action="{{ route('admin.estimates.destroy', $estimate) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">
                            Delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="text-center">No requests yet</td>
            </tr>
        @endforelse
        </tbody>
    </table>

    <div>
        {{ $estimates->links() }}
    </div>
</div>
@endsection
