<?php

namespace App\Http\Controllers;

use App\Http\Repository\Contracts\AuthRepositoryInterface;
use Illuminate\Http\Request;
use App\Http\Requests\Loginrequuest;
use App\Http\Requests\RegisterRequest;
use App\Http\Resources\FetchUserresource;
use App\Models\User;

class AuthController extends Controller
{

    public $authinterface;
    public function __construct(AuthRepositoryInterface $authinterface)
    {
        $this->authinterface = $authinterface;
    }


    public  function Register(RegisterRequest $request)
    {
        $validated = $request->validated();
        return $this->authinterface->Register($validated);
    }


    public function login(Loginrequuest $request)
    {
        $validated = $request->validated();
        return $this->authinterface->login($validated);
    }


    public function logout(Request $request)
    {
        $user = $request->user();

        $user->tokens()->update(['revoked' => true]);

        return response()->json([
            'word' => 'Logged out'
        ], 200);
    }

    public function fetchuserdata()
    {
        $user = User::find(auth()->id());
        $data = FetchUserresource::make($user);
        return response()->json(['data' => $data], 200);
    }
}
