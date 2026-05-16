<?php

namespace App\Http\Controllers\admin;

use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    //
    public function index(){

    $users = User::all(); // Exclude admin users
    return view('admin.user.index', compact('users'));

    }

public function store(Request $request)
{
    $rules = [
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',
        'role' => 'required|in:doctor,receptionist',
    ];

    if ($request->role === 'doctor') {
        $rules['doctor_type'] = 'required|string|max:255';
    }

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    $roleNumber = $request->role === 'doctor' ? 0 : 1;

    User::create([
        'name' => $request->name,
        'email' => $request->email,
        'role' => $roleNumber,
        'doctor_type' => $request->role === 'doctor' ? $request->doctor_type : null,
        'password' => Hash::make($request->password),
    ]);

    return redirect()->back()->with('success', 'User created successfully.');
}


    public function edit($id)
    {
        $user = User::findOrFail($id);

        return response()->json([
            'id'          => $user->id,
            'name'        => $user->name,
            'email'       => $user->email,
            'role'        => $user->role == 0 ? 'doctor' : 'receptionist', // convert role number to string
            'doctor_type' => $user->doctor_type,
        ]);
    }

    // Update user data (POST/PUT request from modal form)
public function update(Request $request, $id)
{
    $user = User::findOrFail($id);

    // Validation rules
    $rules = [
        'name' => 'required|string|max:255',
        'email' => "required|email|unique:users,email,$id",
        'role' => 'required|in:doctor,receptionist',
        'password' => 'nullable|min:6|confirmed',
    ];

    if ($request->role === 'doctor') {
        $rules['doctor_type'] = 'required|string|max:255';
    }

    $validator = Validator::make($request->all(), $rules);

    if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
    }

    // Map role string to number
    $roleNumber = $request->role === 'doctor' ? 0 : 1;

    // Update user
    $user->name = $request->name;
    $user->email = $request->email;
    $user->role = $roleNumber;
    $user->doctor_type = $request->role === 'doctor' ? $request->doctor_type : null;

    // Update password only if provided
    if ($request->filled('password')) {
        $user->password = Hash::make($request->password);
    }

    $user->save();

    return redirect()->back()->with('success', 'User updated successfully.');
}

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back() // Redirect back to users list
                        ->with('success', 'User deleted successfully.');
    }


}
