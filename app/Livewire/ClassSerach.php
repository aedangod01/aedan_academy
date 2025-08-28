<?php

namespace App\Livewire;

use App\Models\ClassMusic;
use Livewire\Component;

class ClassSerach extends Component
{
    public $search = "";
    public function render()
    {
        $result = [];
        $classes = ClassMusic::all();

        if(strlen($this->search) >= 1){
            $result = ClassMusic::where('name' , 'like' , '%'. $this->search.'%')->limit(7)->get();
        }
        return view('livewire.class-serach',
     [
        'searchresults' => $result,
        'classes' => $classes
     ]);
    }
}
