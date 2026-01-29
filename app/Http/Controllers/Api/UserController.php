<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    
   
    public function index()
{
    $user = User::leftJoin('roles', 'users.role_id', '=', 'roles.id')
        ->select(
            'users.*',
            'roles.name as role_name',
        )
        ->get();  

    return response()->json($user);
}

   
  public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string',
        'role_id' => 'required|integer',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6',
        'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'phone' => 'nullable|string'
    ]);

   
    if ($request->hasFile('photo')) {
        $file = $request->file('photo');
        $fileName = time().'_'.$file->getClientOriginalName();
        $validated['photo'] = $file->storeAs('users', $fileName, 'public');
    }

   
    $validated['password_hash'] = Hash::make($validated['password']);
    unset($validated['password']);

    $user = User::create($validated);

    return response()->json([
        'message' => 'User created successfully',
        'data' => $user
    ], 201);
}

    
    public function show($id)
    {
        return response()->json(User::findOrFail($id));
    }

   
    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $user->update([
            'name' => $request->name ?? $user->name,
            'role_id' => $request->role_id ?? $user->role_id,
            'phone' => $request->phone ?? $user->phone,
            'photo' => $request->photo ?? $user->photo,
        ]);

        return response()->json([
            'message' => 'User updated successfully',
            'data' => $user
        ]);
    }

  
    public function destroy($id)
    {
        User::findOrFail($id)->delete();

        return response()->json([
            'message' => 'User deleted successfully'
        ]);
    }
}
