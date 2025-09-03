@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Add New Destination</h1>

<form action="{{ route('destinations.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-4">
        <label class="block mb-1">Name</label>
        <input type="text" name="name" class="border p-2 w-full" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Location</label>
        <input type="text" name="location" class="border p-2 w-full" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Description</label>
        <textarea name="description" class="border p-2 w-full"></textarea>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Photo</label>
        <input type="file" name="photo">
    </div>

    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Save</button>
</form>
@endsection
