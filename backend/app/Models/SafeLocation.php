<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SafeLocation extends Model
{
    protected $fillable = [
        'name',
        'address',
        'type',
        'lat',
        'lng',
        'note',
        'created_by'
    ];
}
