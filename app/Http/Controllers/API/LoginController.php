<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\API\BaseController;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class LoginController extends BaseController
{
    public function register(Request $request) {
        // Validate the incoming request data
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'type' => 'required|string',
            'password' => 'required|string|min:6',
        ]);
    
        // Check for validation errors
        if ($validator->fails()) {
            return $this->sendError('Validation Error', $validator->errors());
        }
    
        // Create the user and hash the password
        $input = $request->all();
        $input['password'] = Hash::make($input['password']);
        $user = User::create($input);
    
        // Create a token for the user
        $token = $user->createToken('osman')->accessToken; // Use plainTextToken for the actual token string
    
        // Prepare the success response
        $success['token'] = $token; // Store the actual token string
        $success['user'] = $user->name;
    
        return $this->sendResponse($success, 'User registered successfully');
    }

    public function login(Request $request) {
        // Validate request data
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|string|min:6',
        ]);
    
        if ($validator->fails()) {
            return $this->sendError('Validation Error', $validator->errors());
        }
    
        // Retrieve credentials from the request
        $credentials = $request->only('email', 'password');
    
        // Attempt to authenticate the user
        if (Auth::attempt($credentials)) {
            $user = Auth::user();
    
            // Create the token for the user
            $token = $user->createToken('osman')->accessToken; // Use plainTextToken to get the actual token string
    
            // Prepare the success response`
            $success['id']=$user->id;
            $success['token'] = $token; // Store the actual token string
            $success['name'] = $user->name;
    
            return $this->sendResponse($success, 'User logged in successfully');
        } else {
            return $this->sendError('Unauthorized', ['error' => 'Invalid credentials']);
        }
    }

 
    
}