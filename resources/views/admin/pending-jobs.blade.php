
@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Pending Jobs</h1>
    @foreach($jobs as $job)
        <div class="p-4 mb-3 border rounded bg-white shadow">
            <h3>{{ $job->title }}</h3>
            <p>{{ $job->description }}</p>
            <form action="{{ route('admin.approveJob', $job->id) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded">Approve</button>
            </form>
            <form action="{{ route('admin.rejectJob', $job->id) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="px-4 py-2 bg-red-500 text-white rounded">Reject</button>
            </form>
        </div>
    @endforeach
</div>
@endsection
