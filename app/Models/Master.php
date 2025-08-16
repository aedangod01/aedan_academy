<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Master extends Model
{
    protected $fillable = [
        'name', 'nat_code' , 'student_code' , 'pay', 'paycart','phone' , 'address','degree'
    ];
}
