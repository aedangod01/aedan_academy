<?php

// namespace Modules\Customer\Http\Controllers;

namespace Modules\Customers\Http\Controllers;
use App\Http\Controllers\Controller;

use Modules\Customers\Http\Request\CustomerRequest;
use App\Models\ClassMusic;
use App\Models\Customer;
use App\Models\Master;

class CustomerController extends Controller
{
    public function index(){
        // $customers = Customer::all();
        $customers = Customer::with(['classMusic', 'master', 'classMusic'])->get();

        return view('customers.all_customer', compact('customers'));
    }
    public function create(){
        $classes = ClassMusic::all();
        $masters = Master::all();
        return view('customers.create_customer', compact('classes', 'masters'));
    }
    public function store(CustomerRequest $request){
        Customer::create([
            'full_name'  => $request->full_name,
            'nat_code'  => $request->nat_code,
            'class_id'  => $request->class_id,
            'mast_id'  => $request->mast_id,

        ]);
    }
    public function destroy($id){
        $customer = Customer::find($id);
        $customer->delete();
        return back();
    }
    public function edit($id){
        $customer = Customer::find($id);
          $classes = ClassMusic::all();
        $masters = Master::all();
        return view('customers.edit_customer',compact('customer','classes' , 'masters'));
    }
    public function update(Customer $customer , CustomerRequest $request){
        $customer->update([
            'full_name'  => $request->full_name,
            'nat_code'  => $request->nat_code,
            'class_id'  => $request->class_id,
            'mast_id'  => $request->mast_id,
        ]);
        return redirect()->route('customer');

    }
}
