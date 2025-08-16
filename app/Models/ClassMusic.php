<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassMusic extends Model
{
    protected $fillable = ['name' , 'price' , 'limit', 'mast_id','duration'];
}
