<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    // Allow mass assignment for these columns
    protected $fillable = [
        'user_id',
        'name',
        'due_date',
        'reminder_date',
        'amount',
        'status',
        'reminder_on',
    ];
}
