<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    /** @use HasFactory<\Database\Factories\ReservationFactory> */
    use HasFactory;

    protected $fillable = ['date_reservation', 'time_reservation', 'status', 'user_id', 'table_id'];

    public function user():BelongsTo
    {
        $this->belongsTo(User::class)
    };

    public function table():BelongsTo
    {
        $this->belongsTo(Table::class)
    }
}
