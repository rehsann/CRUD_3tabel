<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use Illuminate\Http\Request;
use App\Models\Trip;

class ExpenseController extends Controller
{
   public function create()
{
    $trips = Trip::with('destination')->get();
    return view('expenses.create', compact('trips'));
}

    public function store(Request $request)
    {
        $data = $request->validate([
            'trip_id' => 'required|exists:trips,id',
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Expense::create($data);

        return redirect()->route('expenses.index')->with('success', 'Expense berhasil ditambahkan!');
    }

    public function edit(Expense $expense)
    {
        $trips = Trip::with('destination')->get();
        return view('expenses.edit', compact('expense', 'trips'));
    }

    public function update(Request $request, Expense $expense)
    {
        $data = $request->validate([
            'trip_id' => 'required|exists:trips,id',
            'category' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        $expense->update($data);

        return redirect()->route('expenses.index')->with('success', 'Expense berhasil diupdate!');
    }
    /**
     * Remove the specified resource from storage.
     */
 public function destroy(Expense $expense)
    {
        $expense->delete();
        return redirect()->route('expenses.index')->with('success', 'Expense berhasil dihapus!');
    }
     public function index()
    {
        $expenses = Expense::all();
        return view('expenses.index', compact('expenses'));
    }

}