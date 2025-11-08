<?php

namespace App\Http\Repository;

use App\Http\Repository\Contracts\AuthRepositoryInterface;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;


class AuthRepository implements AuthRepositoryInterface
{

    public function Register($validated)
    {
        DB::connection()->beginTransaction();
        $validated['password'] = Hash::make($validated['password']);
        $user = User::create($validated);
        DB::commit();
        return response()->json(['success' => 'your created suuccessfully'], 200);
    }


    public function login($validated)
    {
        $emailcheck = User::where('email', $validated['email'])->first();


        if (!Hash::check($validated['password'], $emailcheck->password)) {
            return response()->json(['error' => 'Invalid credentials.'], 401);
        }
        $token = $emailcheck->createToken('MyAppToken')->accessToken;

        $data = [
            'email' => $emailcheck->email,
            'name' => $emailcheck->name,
            'reference' => $emailcheck->reference,
            'token' => $token
        ];
        return response()->json([
            'data' => $data,
            'success' => 'Your have logged in successfully'
        ], 200);
    }
}
