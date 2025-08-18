<?php

namespace App\Livewire\Auth;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Login extends Component
{
    public $email;
    public $password;
    public $remember = false;

    // قواعد التحقق
    protected function rules()
    {
        return [
            'email' => ['required', 'email'],
            'password' => ['required', 'min:6'],
        ];
    }

    // تنفيذ عملية تسجيل الدخول
    public function login()
    {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password], $this->remember)) {
            session()->regenerate();
            return redirect()->intended(route('admin.dashboard')); // إعادة توجيه المستخدم إلى لوحة التحكم
        }

        // إضافة خطأ مخصص على حقل البريد (أو عام)
        $this->addError('email', 'البريد الإلكتروني أو كلمة المرور غير صحيحة.');
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
