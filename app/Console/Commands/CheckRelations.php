<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Destination;
use App\Models\Trip;
use App\Models\Expense;

class CheckRelations extends Command
{
    protected $signature = 'check:relations';
    protected $description = 'Check Destinations → Trips → Expenses relations';

    public function handle()
    {
        $this->info("=== Cek Relasi Travel Journal ===\n");

        // 1️⃣ Destinations → Trips
        $destinations = Destination::all();
        foreach ($destinations as $dest) {
            $tripsCount = $dest->trips->count();
            $this->line("Destination '{$dest->name}' has {$tripsCount} trip(s).");
        }

        // 2️⃣ Trips → Destination & Expenses
        $trips = Trip::all();
        foreach ($trips as $trip) {
            $destinationName = $trip->destination ? $trip->destination->name : 'NULL';
            $expensesCount = $trip->expenses->count();
            $this->line("Trip ID {$trip->id} belongs to Destination '{$destinationName}' and has {$expensesCount} expense(s).");
        }

        // 3️⃣ Expenses → Trip
        $expenses = Expense::all();
        foreach ($expenses as $expense) {
            $tripId = $expense->trip ? $expense->trip->id : 'NULL';
            $this->line("Expense ID {$expense->id} belongs to Trip ID {$tripId}.");
        }

        $this->info("\n=== Cek Selesai ===");
        return 0;
    }
}
