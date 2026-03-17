<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController as BaseController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Validator;

class AuthController extends BaseController
{

    public function login(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|string|email',
            'password' => 'required|string',
        ]);
        $user = User::firstWhere('email', $validated['email']);

        if (!$user || !\Hash::check($validated['password'], $user->password)) {
            return $this->sendError('Unauthorised.', ['error' => 'Email or password is incorrect']);
        }

        $success['token'] = $user->createToken(config('app.name'))->plainTextToken;
        $success['name'] = $user->name;

        return $this->sendResponse($success, 'User login successfully.');
    }

}
