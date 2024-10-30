<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginAPIRequest;
use App\Http\Requests\RegisterAPIRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Throwable;

class AuthAPIController extends Controller
{
    public function register(Request $request){
        try{
            DB::beginTransaction();
            $user=(new User())->create_user($request);
            $token=$user->createToken('name')->plainTextToken;
            DB::commit();
            return response()->json([
                'data'=>$user,
                'token'=>$token,
            ]);
        }
        catch(Throwable $throwable){
            DB::rollBack();
            return response()->json(['message'=>$throwable->getMessage()],500);
        }
    }

    public function login(LoginAPIRequest $request){
        $credentials=$request->validated();
        if(!Auth::attempt($credentials)){
            return response()->json(['message'=>'Invalid Credentials'],401);
        }
        $user=Auth::user();
        $token=$user->createToken('name')->plainTextToken;
        return response()->json([
            'data'=>$user,
            'token'=>$token,
        ]);
    }

    public function logout(Request $request){
        /** @var User $user */
        $user=$request->user();
        $user->currentAccessToken()->delete();
        return response()->json([
            'status'=>204,
            'message'=>'Logged out successfully'
        ]);
    }
}
