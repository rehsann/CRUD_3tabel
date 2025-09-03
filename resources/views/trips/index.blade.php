@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Trips</h1>

<a href="{{ route('trips.create') }}" class="bg-green-500 text-white px-4 py-2 rounded mb-4 inline-block">Add New Trip</a>

<table class="table-auto w-full border-collapse border border-gray-300">
    <thead>
        <tr class="bg-gray-200">
            <th class="border px-4 py-2">Destination</th>
            <th class="border px-4 py-2">Start Date</th>
            <th class="border px-4 py-2">End Date</th>
            <th class="border px-4 py-2">Notes</th>
            <th class="border px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($trips as $trip)
        <tr>
            <td class="border px-4 py-2">{{ $trip->destination->name }}</td>
            <td class="border px-4 py-2">{{ $trip->start_date }}</td>
            <td class="border px-4 py-2">{{ $trip->end_date }}</td>
            <td class="border px-4 py-2">{{ $trip->notes }}</td>
            <td class="border px-4 py-2 space-x-2">
                <a href="{{ route('trips.edit', $trip->id) }}" class="text-blue-500">Edit</a>
                <form action="{{ route('trips.destroy', $trip->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        <div class="overflow-x-auto">
            <table class="table-auto w-full border-collapse border border-gray-300">
                <!-- table head & body -->
            </table>
        </div>

        @endforeach
    </tbody>
</table>
@endsection
