<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\service;

class serviceController extends Controller
{
    // for add
function insert(Request $req){
    $data=$req->validate([
        "service_name"=>"required",
            "service_time"=>"required",
            "service_price"=>"required"
            
    ]);
$service=new service();
$service->service_name=$req->service_name;
$service->service_price=$req->service_price;
$service->service_time=$req->service_time;
$service->is_active=$req->status;
$service->save();
return redirect()->route("fetchservice");
}
 // for fetch
    function fetch(){
$alldata=service::all();
return view("Admin\Service2.fetchservice",compact("alldata"));
    }
    
// edit
function edit($id){
    $result=service::findorfail($id);
    return view("Admin\Service2.editservice",compact('result'));
}

// for update
function update(Request $req,$id){
$service=service::find($id);
$service->service_name=$req->service_name;
$service->service_price=$req->service_price;
$service->service_time=$req->service_time;
$service->is_active=$req->status;
if($service->save()){
return redirect()->route("fetchservice")->with("success","Data Updated Successfully!");
}
else{
    
return redirect()->route("fetchservice");
}

}
// function delete($id){
    function delete($id){
        if(service::destroy($id)){
        return redirect()->route("fetchservice")->with("error","service deleted");
    }
else{
    return redirect()->route("fetchservice");
}
    }
}



