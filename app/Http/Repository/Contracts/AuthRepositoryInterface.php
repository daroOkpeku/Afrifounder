<?php

namespace App\Http\Repository\Contracts;

interface AuthRepositoryInterface
{

    public function Register($validated);

    public function login($validated);
}
