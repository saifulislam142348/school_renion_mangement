<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'batch_year',
        'amount',
        'payment_method',
        'given_to',
        'remark',
        'status',
    ];
}
