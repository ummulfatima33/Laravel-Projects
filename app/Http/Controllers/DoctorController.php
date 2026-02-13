<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    public function dashboard() {
        return view('doctor.dashboard');
    }

     public function profile() {
        $id =  Auth::user()->id;
        $doctor = User::find($id);
        return view('doctor.profile', compact('doctor'));
    }

    public function profile_store(Request $request) {
        $id =  Auth::user()->id;
         $doctor_detail = new Doctor();
          $doctor_detail->doctor_id = $id;
         $doctor_detail->description = $request->description;
         $doctor_detail->speciality = $request->speciality;
         $doctor_detail->experience = $request->experience;
         $doctor_detail->education = $request->education;
         $doctor_detail->timing = $request->timing;
         $doctor_detail->fees = $request->fees;
         if($request->hasFile('img'))
         {
            $filename = time().''.$request->img->getClientOriginalName();
            $request->img->move(public_path('doctors/profile/',$filename));
            $doctor_detail->image = 'doctors/profile/'.$filename;
         }
         $doctor_detail->save();

        return redirect()->route('doctor.dashboard');
    }

}
