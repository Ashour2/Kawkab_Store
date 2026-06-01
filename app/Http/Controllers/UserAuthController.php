<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class UserAuthController extends Controller
{
    public function changePassword(Request $request)
    {
        return response()->view('cms.admin.changePassword');
    }

    public function updatePassword(Request $request)
    {
        $guard = Auth::guard('admin')->check() ? 'admin' : 'web';

        $validator = Validator::make($request->all(), [
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'كلمة المرور الحالية مطلوبة',
            'new_password.required' => 'كلمة المرور الجديدة مطلوبة',
            'new_password.min' => 'كلمة المرور الجديدة يجب ألا تقل عن 8 أحرف',
            'new_password.confirmed' => 'تأكيد كلمة المرور غير مطابق',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'icon' => 'error',
                'title' => $validator->getMessageBag()->first(),
            ], 400);
        }

        $user = Auth::guard($guard)->user();

        // Verify the current password before allowing a change.
        if (! Hash::check($request->get('current_password'), $user->password)) {
            return response()->json([
                'icon' => 'error',
                'title' => 'كلمة المرور الحالية غير صحيحة',
            ], 400);
        }

        $user->password = Hash::make($request->get('new_password'));
        $isSaved = $user->save();

        return response()->json([
            'icon' => $isSaved ? 'success' : 'error',
            'title' => $isSaved ? 'تم تغيير كلمة المرور بنجاح' : 'حدث خطأ، حاول مرة أخرى',
        ], $isSaved ? 200 : 400);
    }

    public function showLogin()
    {
        return response()->view('cms.auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|string',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'icon' => 'error',
                'title' => $validator->getMessageBag()->first(),
            ], 400);
        }

        // Throttle login attempts: max 5 per email+IP combination.
        $throttleKey = Str::lower($request->input('email')) . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return response()->json([
                'icon' => 'error',
                'title' => "عدد محاولات الدخول كثير. حاول مرة أخرى بعد {$seconds} ثانية.",
            ], 429);
        }

        $credentials = $request->only('email', 'password');

        if (Auth::guard('admin')->attempt($credentials)) {
            RateLimiter::clear($throttleKey);
            $request->session()->regenerate();

            return response()->json([
                'icon' => 'success',
                'title' => 'تم تسجيل الدخول بنجاح',
            ], 200);
        }

        RateLimiter::hit($throttleKey, 60);

        return response()->json([
            'icon' => 'error',
            'title' => 'بيانات الدخول غير صحيحة',
        ], 400);
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('view.login');
    }
}
