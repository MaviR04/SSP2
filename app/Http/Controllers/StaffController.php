<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StaffController extends Controller
{
    public function ShowStaff(){
        $staffs = [
            ["name"=>"Mavinda","experience"=>2, "salary"=>40000],
            ["name"=> "Savindu","experience"=> 2,"salary"=>600000],
            ["name"=> "Kubii","experience"=> 5,"salary"=>900000],
        ];

        return view("staff",compact("staffs"));

    }
}
