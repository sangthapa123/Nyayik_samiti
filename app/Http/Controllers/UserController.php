<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Rules\UserCheckOldPassword;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        return view('user/index', [
            'set' => User::all()
        ]);
    }

    protected function store(Request $request)
    {

        $request->validate([
            'name' => ['required', 'string', 'max:255'] ,
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'string', 'max:255'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request['password']),
            'role' => $request->role,

        ]);

        return response([
            'status' => 'success',
            'message'=>'Created Success',
            'redirectUrl'=>url()->previous(),
        ]);

    }

    public function edit($id)
    {
        $sets = User::find($id);
        return view('user/edit', ['set' => $sets]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($id)],
            'role' => ['required', 'string', 'max:255'],
        ]);

        $sets = User::find($id);
        $sets->name = $request->name;
        $sets->email = $request->email;
        $sets->role = $request->role;
        $sets->update();

        return response([
            'status' => 'success',
            'message'=>'Updated Success',
            'redirectUrl'=>url()->previous(),
        ]);
    }

    public function passwordReset($id)
    {
        return view('user/password_reset',[
            'user_id' => $id
        ]);
    }

    public function updatePassword(Request $request, $id)
    {
        $request->validate([
            'oldpassword' => ['required', new UserCheckOldPassword($id)],
            'new_password' => 'required|same:password_confirmation|min:6',
            'password_confirmation' => 'required',
        ]);

        $user = User::find($id);
        $user->password = Hash::make($request->new_password);
        $user->update();

        return response([
            'status' => 'success',
            'message'=>'Saved Success',
            'redirectUrl'=>url('users'),
        ]);
    }

    public function updateStatus(Request $request, $id)
    {
        $sets = User::find($id);
        $sets->active = ($sets->active == '1') ? '0' : '1';
        $sets->update();

        return back();
    }

    function destroy($id)
    {
        $data = User::find($id);
        $data->update([
            'status' => false
        ]);
        return redirect('/users');
    }
}
