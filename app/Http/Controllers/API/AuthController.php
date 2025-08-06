<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Http\Resources\UserResource;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('users', 'public');
        }

        $data['password'] = Hash::make($request->password);
        $user = User::create($data);


        if (!$user) {
            return error(__('api.User registration failed'), ['error' => __('api.Internal server error')], 500);
        }

        $token = JWTAuth::fromUser($user);

        return success([
            'user' => new UserResource($user),
            'token' => $token,
        ], __('api.User registered successfully'), 201);
    }

    public function login(LoginRequest $request)
    {
        dd(1);
        $credentials = $request->only('email', 'password');
        if (!$token = JWTAuth::attempt($credentials)) {
            return error(__('api.Invalid credentials'), 401, ['error' => __('api.Email or password is incorrect')]);
        }
        $user = auth()->user();

        return success([
            'token' => $token,
            'user' => $user,
        ], __('api.User login successfully'), 200);
    }

    public function profile()
    {
        return success(new UserResource(auth()->user()), __('api.User Profile'), 201);
    }

    public function logout()
    {
        auth()->logout();
        return success([], __('api.User Loged out  successfully'), 201);
    }
}
