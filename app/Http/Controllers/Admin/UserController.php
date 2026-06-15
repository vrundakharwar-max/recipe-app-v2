<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $users = User::when($search,function($query) use ($search){

                    $query->where('name','like',"%$search%")
                          ->orWhere('email','like',"%$search%");

                })
                ->latest()
                ->paginate(5);

        return view('admin.users.index',
            compact('users'));
    }

    public function view($id)
    {
        $user = User::findOrFail($id);

        return view('admin.users.view',
            compact('user'));
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);

        return view('admin.users.edit',
            compact('user'));
    }

    public function update(Request $request, $id)
{
$user = User::findOrFail($id);

$user->name = $request->name;

$user->email = $request->email;

$user->role = $request->role;

$user->save();

return back()->with('success',
    'User Updated Successfully');

}
    public function delete($id)
    {
        $user = User::findOrFail($id);

        $user->delete();

        return back()->with('success',
            'User Deleted Successfully');
    }

    public function block($id)
    {
        $user = User::findOrFail($id);

        if($user->is_blocked == 0){

            $user->is_blocked = 1;

        }else{

            $user->is_blocked = 0;

        }

        $user->save();

        return back()->with('success',
            'User Status Updated');
    }

    public function store(Request $request)
{
$request->validate([
    'name' => 'required',

    'email' => 'required|email|unique:users',

    'password' => 'required|min:4',

    'role' => 'required'

]);

User::create([

    'name' => $request->name,

    'email' => $request->email,

    'password' => bcrypt($request->password),

    'role' => $request->role

]);

return back()->with('success',
    'User Added Successfully');


}

}