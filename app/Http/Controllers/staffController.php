<?php

namespace App\Http\Controllers;
use App\Models\service;
use App\Models\staff;
use Illuminate\Http\Request;

class staffController extends Controller
{
      function index(){
       $services = service::all();

    return view('Admin/Staff/addstaff', compact('services'));
    }
    
    public function insert(Request $req)
{
    $req->validate([
        "staff_name" => "required",
        "role" => "required",
        "start_time" => "required",
        "end_time" => "required",
        "service_id" => "required|array",
    ]);

    $staff = new Staff();

    $staff->full_name = $req->staff_name;
    $staff->role = $req->role;
    $staff->start_time = $req->start_time;
    $staff->end_time = $req->end_time;
    $staff->save();

    // SAVE INTO PIVOT TABLE
    $staff->services()->attach($req->service_id);

    return redirect()->route("fetchstaff");
}

function fetch(){
    $staff = Staff::with('services')->get();
    return view("Admin/Staff/fetchstaff",compact("staff"));
}

public function edit($id)
{
    $result = staff::with('services')->findOrFail($id);

    $services = service::all();

    return view(
        "Admin.Staff.editstaff",
        compact('result', 'services')
    );
}
// update

public function update(Request $req, $id)
{
    $req->validate([
        "staff_name" => "required",
        "role" => "required",
        "start_time" => "required",
        "end_time" => "required",
        "service_id" => "required|array"
    ]);

    $staff = Staff::findOrFail($id);

    $staff->full_name = $req->staff_name;
    $staff->role = $req->role;
    $staff->start_time = $req->start_time;
    $staff->end_time = $req->end_time;

    $staff->save();

    // UPDATE PIVOT TABLE
    $staff->services()->sync($req->service_id);

    return redirect()->route('fetchstaff')
        ->with('success', 'Staff Updated Successfully');
}

public function delete($id)
{
    $staff = staff::findOrFail($id);

    $staff->delete();

    return redirect()
        ->back()
        ->with('error', 'Staff Deleted Successfully');
}








}