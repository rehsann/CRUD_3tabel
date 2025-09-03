@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-4">Expenses</h1>

<a href="{{ route('expenses.create') }}" class="bg-green-500 text-white px-4 py-2 rounded mb-4 inline-block">Add New Expense</a>

<table class="table-auto w-full border-collapse border border-gray-300">
    <thead>
        <tr class="bg-gray-200">
            <th class="border px-4 py-2">Trip</th>
            <th class="border px-4 py-2">Category</th>
            <th class="border px-4 py-2">Amount</th>
            <th class="border px-4 py-2">Description</th>
            <th class="border px-4 py-2">Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($expenses as $expense)
        <tr>
            <td class="border px-4 py-2">{{ $expense->trip->destination->name }} ({{ $expense->trip->start_date }} - {{ $expense->trip->end_date }})</td>
            <td class="border px-4 py-2">{{ $expense->category }}</td>
            <td class="border px-4 py-2">{{ number_format($expense->amount, 2) }}</td>
            <td class="border px-4 py-2">{{ $expense->description }}</td>
            <td class="border px-4 py-2 space-x-2">
                <a href="{{ route('expenses.edit', $expense->id) }}" class="text-blue-500">Edit</a>
                <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-500" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection