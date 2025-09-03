<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Trip;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = ['trip_id', 'category', 'amount', 'description'];

    public function trip()
    {
        return $this->belongsTo(Trip::class);
    }
}
