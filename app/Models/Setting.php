<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    // Allow mass assignment for these columns
    protected $fillable = [
        'name',
        'value',
    ];
}
