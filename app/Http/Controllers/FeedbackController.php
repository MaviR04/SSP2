<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function show(){
        return view("feedback");
    }

    public function submit(Request $request){
        $validated = $request->validate([
            "name"=> "required|min:3",
            "comments"=> "required|min:3",
        ]);

        return redirect("/feedback")->with("success","form submitted succesfully");
    }
}
