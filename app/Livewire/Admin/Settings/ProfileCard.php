<?php
// app/Livewire/Admin/Settings/ProfileCard.php
namespace App\Livewire\Admin\Settings;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProfileCard extends Component
{
    public $name, $email, $phone, $address, $notes;

    public function mount()
    {
        $u = Auth::user();
        $this->name    = $u->name;
        $this->email   = $u->email;
        $this->phone   = $u->phone ?? '';
        $this->address = $u->address ?? '';
        $this->notes   = $u->notes ?? '';
    }

    public function resetForm()
    {
        $u = Auth::user();
        $this->name    = $u->name;
        $this->email   = $u->email;
        $this->phone   = $u->phone ?? '';
        $this->address = $u->address ?? '';
        $this->notes   = $u->notes ?? '';
        $this->resetErrorBag();
        $this->resetValidation();
    }

    public function save()
    {
        $u = Auth::user();

        $this->validate([
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['required', 'email', Rule::unique('users', 'email')->ignore($u->id)],
            'phone'   => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:255'],
            'notes'   => ['nullable', 'string', 'max:1000'],
        ]);

        $u->update([
            'name'    => $this->name,
            'email'   => $this->email,
            'phone'   => $this->phone,
            'address' => $this->address,
            'notes'   => $this->notes,
        ]);

        $this->dispatch('toast', 'تم تحديث المعلومات الشخصية بنجاح', 'success');
    }

    public function render()
    {
        return view('livewire.admin.settings.profile-card');
    }
}
