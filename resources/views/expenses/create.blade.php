@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Add New Expense</h1>

<form action="{{ route('expenses.store') }}" method="POST">
    @csrf

    <div class="mb-4">
        <label class="block mb-1">Trip</label>
        <select name="trip_id" class="border p-2 w-full" required>
            <option value="">-- Select Trip --</option>
            @foreach($trips as $trip)
                <option value="{{ $trip->id }}">
                    {{ $trip->destination->name }} ({{ $trip->start_date }} - {{ $trip->end_date }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Category</label>
        <input type="text" name="category" class="border p-2 w-full" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Amount</label>
        <input type="number" name="amount" step="0.01" class="border p-2 w-full" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Description</label>
        <textarea name="description" class="border p-2 w-full"></textarea>
    </div>

    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Save</button>
</form>
@endsection
