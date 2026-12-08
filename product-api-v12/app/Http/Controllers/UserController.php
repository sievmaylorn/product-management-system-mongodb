<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    /**
     * Display a listing of all users.
     */
    public function index()
    {
        $users = User::all();

        return response()->json([
            'status'  => 'success',
            'message' => 'Users retrieved successfully.',
            'data'    => $users
        ], 200);
    }

    /**
     * Store a newly created user in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role'     => 'required|string|in:admin,user,manager',
        ]);

        $validated['password'] = Hash::make($validated['password']);

        $user = User::create($validated);

        return response()->json([
            'status'  => 'success',
            'message' => 'User created successfully.',
            'data'    => $user
        ], 201);
    }

    /**
     * Display the specified user.
     */
    public function show($id)
    {
        // Search user by MongoDB _id or id
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'status'  => 'error',
                'message' => 'User not found in database.'
            ], 404);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'User retrieved successfully.',
            'data'    => $user
        ], 200);
    }
public function update(Request $request, $id)
{
    $user = User::find($id);

    if (!$user) {
        return response()->json([
            'status'  => 'error',
            'message' => 'User not found.'
        ], 404);
    }

    $validated = $request->validate([
        'name'     => 'sometimes|required|string|max:255',
        'email'    => ['sometimes', 'required', 'string', 'email', 'max:255', Rule::unique('users')->ignore($user->id)],
        'password' => 'nullable|string|min:8',
        // DO NOT validate or update 'role' here unless the request comes from an admin
    ]);

    if (!empty($validated['password'])) {
        $validated['password'] = Hash::make($validated['password']);
    } else {
        unset($validated['password']);
    }

    $user->update($validated);

    return response()->json([
        'status'  => 'success',
        'message' => 'User updated successfully.',
        'data'    => $user
    ], 200);
}

    /**
     * Remove the specified user from storage.
     */
    public function destroy($id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json([
                'status'  => 'error',
                'message' => 'User not found.'
            ], 404);
        }

        $user->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'User deleted successfully.'
        ], 200);
    }
}
