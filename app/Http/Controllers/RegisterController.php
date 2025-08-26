<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class RegisterController extends Controller
{
    public function show(){
        return view("register");
    }

    public function submit(Request $request){
        $validated = $request->validate([
            'name'=>'required|min:3',
            'email'=> 'required|email',
        ]); //look into other valiations

        return redirect()->route('register-submit')->with('success','form submitted succesfully');
    }

    public function index(){
        $users = User::all();
        return view('users.index', compact('users'));
    }

    public function edit($id){
        $user = User::findOrFail($id);

        return view('users.edit', compact('user'));
    }
    public function update(Request $request, $id){
        $validated = $request->validate([
            'name'=> 'required',
            'email'=> 'required | email',
        ]);
        $user = User::findOrFail($id);
        $user->update($validated);
        return redirect()->route('users.index')->with('success','User updated!');
    }

    public function destroy($id){
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('users.index')->with('success','User deleted');
    }
}

