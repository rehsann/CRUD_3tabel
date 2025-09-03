@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Edit Expense</h1>

<form action="{{ route('expenses.update', $expense->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-4">
        <label class="block mb-1">Trip</label>
        <select name="trip_id" class="border p-2 w-full" required>
            <option value="">-- Select Trip --</option>
            @foreach($trips as $trip)
                <option value="{{ $trip->id }}" {{ $expense->trip_id == $trip->id ? 'selected' : '' }}>
                    {{ $trip->destination->name }} ({{ $trip->start_date }} - {{ $trip->end_date }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Category</label>
        <input type="text" name="category" value="{{ $expense->category }}" class="border p-2 w-full" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Amount</label>
        <input type="number" name="amount" step="0.01" value="{{ $expense->amount }}" class="border p-2 w-full" required>
    </div>

    <div class="mb-4">
        <label class="block mb-1">Description</label>
        <textarea name="description" class="border p-2 w-full">{{ $expense->description }}</textarea>
    </div>

    <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">Update</button>
</form>
@endsection
