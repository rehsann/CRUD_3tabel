@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Destination</h1>

<form action="{{ route('destinations.update', $destination->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block mb-1">Name</label>
        <input type="text" name="name" value="{{ $destination->name }}" class="border p-2 w-full" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Location</label>
        <input type="text" name="location" value="{{ $destination->location }}" class="border p-2 w-full" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Description</label>
        <textarea name="description" class="border p-2 w-full">{{ $destination->description }}</textarea>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Photo</label>
        <input type="file" name="photo">
        @if($destination->photo)
            <img src="{{ asset('storage/'.$destination->photo) }}" class="w-16 h-16 object-cover mt-2">
        @endif
    </div>

    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection
