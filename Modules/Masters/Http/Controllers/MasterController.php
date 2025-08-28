<?php


namespace Modules\Masters\Http\Controllers;
use App\Http\Controllers\Controller;

use Modules\Customers\Http\Request\CustomerRequest;
use App\Models\ClassMusic;
use App\Models\Customer;
use App\Models\Master;
use Modules\Masters\Http\Request\MasterRequest;

class MasterController extends Controller
{
    public function index(){
        $masters = Master::all();
        
        return view('masters::masters.all_master', compact('masters'));
        
    }
    public function create(){
      
        return view('masters::masters.create_master');
    }
    public function store(MasterRequest $request){
        Master::create([
            'name'  => $request->name,
            'nat_code'  => $request->nat_code,
            'pay'  => $request->pay,
            'phone' => $request->phone,
            'paycart' => $request->paycart,
            'degree' => $request->degree,
            'address' => $request->address

        ]);
    }
    public function destroy($id){
        $master = Master::find($id);
        $master->delete();
        return back();
    }
    public function edit($id){
        $master = Master::find($id);
        return view('masters::masters.edit_customer',compact( 'master'));
    }
    public function update(Master $master , MasterRequest $request){
        $master->update([
            'name'  => $request->name,
            'nat_code'  => $request->nat_code,
            'phone'  => $request->phone,
            'address'  => $request->address,
            'paycart'  => $request->paycart,
            'degree'  => $request->degree,
            'pay'  => $request->pay,
        ]);
        return redirect()->route('customer');

    }
}
