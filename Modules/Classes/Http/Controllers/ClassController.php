<?php


namespace Modules\CLasses\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\ClassMusic;


use App\Models\Master;
use Modules\Classes\Http\Request\ClassRequest;

class ClassController extends Controller
{
    public function index(){
        $classes = ClassMusic::all();
        
        return view('class::class.all_class', compact('classes'));
    }
    public function create(){
        $masters = Master::all();
        return view('class::class.create_class', compact('masters'));
    }
    public function store(ClassRequest $request){
        ClassMusic::create([
            'name'  => $request->name,
            'price'  => $request->price,
            'limit'  => $request->limit,
            'mast_id'  => $request->mast_id,
            'duration'  => $request->duration,

        ]);
    }
    public function destroy($id){
        $class = ClassMusic::find($id);
        $class->delete();
        return back();
    }
    public function edit($id){
        $class = ClassMusic::find($id);
          $masters = Master::all();
        return view('class::class.edit_class',compact('class' , 'masters'));
    }
    public function update(ClassMusic $class , ClassRequest $request){
        $class->update([
           'name'  => $request->name,
            'price'  => $request->price,
            'limit'  => $request->limit,
            'mast_id'  => $request->mast_id,
            'duration'  => $request->duration,
        ]);
        return redirect()->route('class');

    }
}
