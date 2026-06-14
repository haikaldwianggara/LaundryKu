<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Laundry extends Model
{
    protected $connection = 'mongodb';

    protected $collection = 'laundries';

    protected $fillable = [
        'customer_name',
        'phone',
        'service_type',
        'weight',
        'price',
        'status',
        'user_id',
        'kurir_id',
        'tracking',
        'invoice',
        'rating',
        'review',
    ];
}
