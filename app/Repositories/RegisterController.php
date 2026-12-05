<?php

namespace App\Repositories;

use App\Services\RegistrationService;
use Illuminate\Http\Request;

class RegisterController
{
    public function register(Request $request, RegistrationService $service)
    {
        $validated = $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        $validated['password'] = bcrypt($validated['password']);

        $user = $service->register($validated);

        return response()->json([
            'message' => 'User created',
            'user' => $user,
        ]);
    }
}
