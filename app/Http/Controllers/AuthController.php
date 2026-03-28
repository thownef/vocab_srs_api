<?php

namespace App\Http\Controllers;

use App\Actions\Auth\GetProfileAction;
use App\Actions\Auth\LoginAction;
use App\Actions\Auth\RegisterAction;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use Illuminate\Http\JsonResponse;

class AuthController extends Controller
{
    public function register(RegisterRequest $request, RegisterAction $action): JsonResponse
    {
        return $action($request->validated());
    }

    public function login(LoginRequest $request, LoginAction $action): JsonResponse
    {
        return $action($request->validated());
    }

    public function me(GetProfileAction $action): JsonResponse
    {
        return ($action)();
    }
}
