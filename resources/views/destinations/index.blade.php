@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Destinations</h1>
<a href="{{ route('destinations.create') }}" class="bg-green-500 text-white px-4 py-2 rounded">Add New</a>
<table class="table-auto w-full mt-4">
    <thead>
        <tr>
            <th class="border px-4 py-2">Name</th>
            <th class="border px-4 py-2">Location</th>
            <th class="border px-4 py-2">Photo</th>
            <th class="border px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($destinations as $destination)
        <tr>
            <td class="border px-4 py-2">{{ $destination->name }}</td>
            <td class="border px-4 py-2">{{ $destination->location }}</td>
            <td class="border px-4 py-2">
                @if($destination->photo)
                    <img src="{{ asset('storage/'.$destination->photo) }}" class="w-16 h-16 object-cover">
                @endif
            </td>
            <td class="border px-4 py-2">
                <a href="{{ route('destinations.edit', $destination->id) }}" class="text-blue-500">Edit</a>
                <form action="{{ route('destinations.destroy', $destination->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection