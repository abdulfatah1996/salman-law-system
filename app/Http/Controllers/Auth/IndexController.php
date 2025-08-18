<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IndexController extends Controller
{
    /**
     * عرض صفحة تسجيل الدخول إذا لم يكن المستخدم مسجل دخول.
     */
    public function login()
    {
        if (Auth::check()) {
            return redirect()->route('admin.dashboard'); // إعادة توجيه المستخدم إلى لوحة التحكم إذا كان مسجل دخول
        }

        return view('Auth.login'); // اسم صفحة تسجيل الدخول
    }

    /**
     * تسجيل الخروج من التطبيق.
     */
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }


    //settings
    public function settings()
    {
        return view('admin.settings');
    }


}
