<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class LoginRegisterController extends BaseController
{
    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'first_name' => 'required',
            'last_name' => 'required',
            'email' => 'required|email',
            'phone_number' => 'required',
            'password' => 'required',
            'c_password' => 'required|same:password',
            'Account_Type' => 'required',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        // Check if email already exists
        $emailExists = User::where('email', $request->email)->exists();
        if ($emailExists) {
            return $this->sendError('Registration Error.', 'This email is already registered. Please login instead.');
        }

        // Check if phone number already exists
        $phoneExists = User::where('phone_number', $request->phone_number)->exists();
        if ($phoneExists) {
            return $this->sendError('Registration Error.', 'This phone number is already registered.');
        }

        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        $user = User::create($input);

        $success['token'] = $user->createToken('MyApp')->plainTextToken;
        $success['name'] = $user->first_name . ' ' . $user->last_name;
        $success['user_id'] = $user->id;

        return $this->sendResponse($success, 'User registered successfully');
    }

    public function login(Request $request)
{
    $credentials = ['email' => $request->email, 'password' => $request->password];

    if (Auth::attempt($credentials)) {
        $user = Auth::user();
        $success['token'] = $user->createToken('MyApp')->plainTextToken;
        $success['name'] = $user->first_name . ' ' . $user->last_name;
        $success['Account_Type'] = $user->Account_Type;
        $success['data'] = $credentials;

        return $this->sendResponse($success, 'User login successful.');

    } else {
        $existingUser = User::where('email', $request->email)->first();
        if ($existingUser) {
            return $this->sendError('Unauthorized', ['error' => 'Incorrect password.']);
        } else if ($existingUser && !Auth::attempt($credentials)) {
            return $this->sendError('Unauthorized', ['error' => 'Email and password are incorrect.']);
        } else {
            return $this->sendError('Unauthorized', ['error' => 'Email not found.']);
        }
    }
}
}
