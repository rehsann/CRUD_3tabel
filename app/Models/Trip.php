<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Destination;
use App\Models\Expense;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = ['destination_id', 'start_date', 'end_date', 'notes'];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function expenses()
    {
        return $this->hasMany(Expense::class);
    }
}
