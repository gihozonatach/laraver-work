<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockManager extends Model
{
    protected $table = 'stock-managers';

    protected $fillable = [
        'username',
        'password',
    ];
}
