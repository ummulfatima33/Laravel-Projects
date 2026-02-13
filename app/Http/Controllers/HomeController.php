<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class HomeController extends Controller
{
  public function home(){
    $doctors = User::where('usertype','=',1)->get();
    return view('home', compact('doctors'));
  }

  public function doctor_detail($id){
    $doctor = User::where('id','=',$id)->firstOrFail();
    return view('doctor-detail', compact('doctor'));
  }
}
