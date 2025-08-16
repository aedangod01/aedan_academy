<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['full_name' , 'nat_code' , 'class_id' , 'mast_id'];
}
