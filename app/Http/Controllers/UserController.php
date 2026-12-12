<?php

namespace App\Http\Controllers;

use App\Models\Adduser;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show(){
        return view('Users.adduser');
    }

    public function add_user(Request $request)
    {
        $adduser = new Adduser(); 
        $adduser->name = $request->name;
        $adduser->email = $request->email;
        $adduser->password = $request->password;

        $adduser->save();

        return redirect('/allusers');
    }

    public function fetch(){
        $adduser = Adduser::all();
        return view('Users.fetchuser', compact('adduser'));
    }

    public function edituser($id){
        $edituser = Adduser::find($id);
        return view ('Users.edituser', compact('edituser'));
    }

    public function edit_data($id ,Request $request){
        $edituser = Adduser::find($id);
        $edituser->name = $request->name;
        $edituser->email = $request->email;
        $edituser->password = $request->password;
        $edituser->save();

        return redirect('/allusers');
    }

    public function delete($id){
        $adduser = Adduser::find($id);
        $adduser->delete();
        return redirect()->back();
    }
}
