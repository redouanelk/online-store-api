<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\Global\User\UserResource;
use App\Http\Responses\ApiResponses;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class authController extends Controller
{
    public function login(Request $request){
        $credentials = $request->validate([
            "email"=>"required|email|string",
            "password"=>"required|string"
        ]);
        if(!Auth::attempt(array_merge($credentials))){
            return ApiResponses::error(404, "Invalid credentials");
        }

        $user = $request->user();
        $token = $user->createToken("Personal access token")->plainTextToken;

        $data = [
            'user'=>new UserResource($user),
            'token'=>$token
        ];
        return ApiResponses::data(200,$data,'');
    }
}
