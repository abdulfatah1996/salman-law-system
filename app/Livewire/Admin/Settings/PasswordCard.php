<?php

// app/Livewire/Admin/Settings/PasswordCard.php
namespace App\Livewire\Admin\Settings;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class PasswordCard extends Component
{
    public $current_password, $password, $password_confirmation;

    //rules
    protected $rules = [
        'current_password' => ['required', 'current_password'],
        'password'         => ['required', 'string', 'min:8', 'confirmed'],
    ];

    protected $messages = [
        'current_password.required' => 'يرجى إدخال كلمة المرور الحالية.',
        'current_password.current_password' => 'كلمة المرور الحالية غير صحيحة.',
        'password.required' => 'يرجى إدخال كلمة المرور الجديدة.',
        'password.min' => 'يجب أن تتكون كلمة المرور الجديدة من 8 أحرف على الأقل.',
        'password.confirmed' => 'تأكيد كلمة المرور الجديدة غير متطابق.',
    ];

    public function resetForm()
    {
        $this->reset(['current_password', 'password', 'password_confirmation']);
        // يبقى المودال مقفول
    }

    public function save()
    {
        $this->validate();

        Auth::user()->update([
            'password' => Hash::make($this->password),
        ]);

        $this->resetForm();
        $this->dispatch('toast', 'تم تغيير كلمة المرور بنجاح', 'success');
    }

    public function render()
    {
        return view('livewire.admin.settings.password-card');
    }
}
