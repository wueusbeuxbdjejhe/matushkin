<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Zayavka extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'date',
        'payment_method',
    ];
    protected $table = 'zayavka';
}
