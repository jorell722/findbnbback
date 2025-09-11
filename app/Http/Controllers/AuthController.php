<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use App\Models\User;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $validated = $request ->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
           'role_id' => 'nullable|exists:roles,id',
        ]);
        $validated['password'] = Hash::make($validated['password']);

        try{
            $user =User::create($validated);
dd($user);

            return response()->json([
                'message' => 'Registration Successful!',
                'user' =>$user
            ], 201);
         }
         catch(\Exception $exception){
            return response()->json([
                'error' => 'Registration Failed.',
                'Message' => $exception->getMessage()

            ], 500);
         }
        }
        public function login(Request $request)
        {
            $validated =$request->validate([
                'email' => 'required|string|email',
                'password' => 'required'
            ]);
            try{

                $user= User::where('email', $validated['email'])->first();
                if(!$user || !Hash::check($validated['password'], $user->password)) {
                    throw ValidationException::withMessages([
                        'email' => ['The provided credentials are incorrect.'],
                    ]);
                }

                $token = $user->createToken ('auth-token') ->plainTextToken;
                return response()->json([
                    'message' => 'Login Successful!',
                    'user' => $user,
                    'token' => $token,
                    'abilities' => $user->abilities()
                ]);
            }
            catch(\Exception $exception){
                return response()->json([
                    'error' => 'Invalid Credentials.'
                ], 500);
            }
        }
        public function logout(Request $request){
            $request->user()->currentAccessToken()->delete();
            return response()->json([
                'message' => ' Log Out Successful.'
            ]);
        }
}


