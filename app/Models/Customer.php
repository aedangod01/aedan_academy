<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = ['full_name' , 'nat_code' , 'class_id' , 'mast_id'];
    public function classMusic(){
        return $this->belongsTo(ClassMusic::class , 'class_id');
    }
    public function master(){
        return $this->belongsTo(Master::class , 'mast_id');
    }
}
