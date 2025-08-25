<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserAuthController extends Controller
{
    public function changePassword(Request $request)
    {
        return response()->view('cms.admin.changePassword');
    }

    public function updatePassword(Request $request)
    {
        $guard = auth('admin')->check() ? 'admin' : 'author';
        $validator = Validator($request->all(), [
            'current_password' => 'required' . $guard,
            'new_password' => 'required|confirmed',
            'new_password_confirmation' => 'required|string',

        ], []);
        if (!$validator->fails()) {
            $user = auth($guard)->user();
            $user->password = Hash::make($request->get('new_password'));

            $isSaved = $user->save();

            return response()->json([
                'icon' => $isSaved ? 'success' : 'error',
                'title' => $isSaved ? 'success' : 'error'
            ], $isSaved ? 200 : 400);
        } else {
            return response()->json([
                'icon' => 'error',
                'title' => $validator->getMessageBag()->first()
            ]);
        }
    }

    public function showLogin()
    {
        return response()->view('cms.auth.login');
    }
public function login(Request $request)
{
    $validator = Validator::make($request->all(), [
        'email' => 'required|email|string',
        'password' => 'required|min:6'
    ]);

    if ($validator->fails()) {
        return response()->json([
            'icon' => 'error',
            'title' => $validator->getMessageBag()->first(),
        ], 400);
    }

    $credentials = $request->only('email', 'password');

    if (Auth::guard('admin')->attempt($credentials)) {
        return response()->json([
            'icon' => 'success',
            'title' => 'Login Successful'
        ], 200);
    }

    return response()->json([
        'icon' => 'error',
        'title' => 'Login Failed'
    ], 400);
}

 public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        return redirect()->route('view.login');
    }
}
