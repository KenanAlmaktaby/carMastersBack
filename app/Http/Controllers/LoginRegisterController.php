<?php

namespace App\Http\Controllers;
use App\Http\Controllers\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\admin;
use Illuminate\Support\Facades\Hash;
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

        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        $user = User::create($input); // Use `create` instead of `CREATE`

        $success['token'] = $user->createToken('MyApp')->plainTextToken;
        $success['name'] = $user->name;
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
// public function loginAdmin(Request $request)
// {
//     $credentials = ['email' => $request->email, 'password' => $request->password];

//     if (Auth::guard('admin')->attempt($credentials)) {
//         $admin = Auth::admin();
//         $success['token'] = $admin->createToken('MyApp')->plainTextToken;
//         $success['name'] = $admin->first_name . ' ' . $admin->last_name;
//         return $this->sendResponse($success, 'User login successful.');
//     } else {
//         $existingUser = admin::where('email', $request->email)->first();
//         if ($existingUser) {
//             return $this->sendError('Unauthorized', ['error' => 'Incorrect password.','data'=>$credentials]);
//         } else if ($existingUser && !Auth::attempt($credentials)) {
//             return $this->sendError('Unauthorized', ['error' => 'Email and password are incorrect.']);
//         } else {
//             return $this->sendError('Unauthorized', ['error' => 'Email not found.']);
//         }
//     }
// }
// public function loginAdmin(Request $request)
// {
//     $credentials = ['email' => $request->email, 'password' => $request->password];

//     $existingUser = Admin::where('email', $request->email)->first();

//     if ($existingUser) {
//         if (Hash::check($request->password, $existingUser->password)) {
//             // Password matches, proceed with login
//             $token = $existingUser->createToken('MyApp')->plainTextToken;
//             $name = $existingUser->first_name . ' ' . $existingUser->last_name;
//             return $this->sendResponse(['token' => $token, 'name' => $name], 'User login successful.');
//         } else {
//             // Incorrect password
//             return $this->sendError('Unauthorized', ['error' => 'Incorrect password.']);
//         }
//     } else {
//         // Email not found
//         return $this->sendError('Unauthorized', ['error' => 'Email not found.']);
//     }
// }
    // public function login(Request $request){
    //     if(Auth::attempt(['email'=>$request->email,'password'=> $request->password]))
    //     {
    //     $user = Auth::user();
    //     $success['token']= $user-> createToken('MyApp')->plainTextToken;
    //     $success['name']= $user->first_name . ' ' . $user->last_name;;
    //     return $this->sendResponse($success,'user login successfuly.');
    //  }  else {
    //      return $this->sendError('Unauthorised',['error=>Unauthorised']);
    //     }
    // }
}
