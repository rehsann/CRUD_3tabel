@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Trip</h1>

<form action="{{ route('trips.update', $trip->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block mb-1">Destination</label>
        <select name="destination_id" class="border p-2 w-full" required>
            <option value="">-- Select Destination --</option>
            @foreach($destinations as $destination)
                <option value="{{ $destination->id }}" {{ $trip->destination_id == $destination->id ? 'selected' : '' }}>
                    {{ $destination->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Start Date</label>
        <input type="date" name="start_date" value="{{ $trip->start_date }}" class="border p-2 w-full" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">End Date</label>
        <input type="date" name="end_date" value="{{ $trip->end_date }}" class="border p-2 w-full" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Notes</label>
        <textarea name="notes" class="border p-2 w-full">{{ $trip->notes }}</textarea>
    </div>

    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection
