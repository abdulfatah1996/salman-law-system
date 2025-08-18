<?php

namespace App\Livewire\Components;

use Livewire\Component;

class Toast extends Component
{
    public $toasts = [];

    protected $listeners = ['toast' => 'addToast'];

    public function addToast($message, $type = 'success')
    {
        $this->toasts[] = [
            'id' => uniqid(),
            'message' => $message,
            'type' => $type,
            'created_at' => now()->timestamp, // نحفظ وقت الإنشاء بالثواني
        ];
    }

    public function removeToast($id)
    {
        $this->toasts = collect($this->toasts)->reject(fn($toast) => $toast['id'] === $id)->values()->toArray();
    }

    public function dismiss($id)
    {
        $this->toasts = collect($this->toasts)
            ->reject(fn($t) => $t['id'] === $id)
            ->values()
            ->toArray();
    }

    public function removeExpiredToasts()
    {
        $now = now()->timestamp;

        // نحتفظ فقط بالتوستات التي لم يمر عليها أكثر من 5 ثواني
        $this->toasts = collect($this->toasts)
            ->filter(fn($toast) => ($now - $toast['created_at']) < 5)
            ->values()
            ->toArray();
    }


    public function render()
    {
        return view('livewire.components.toast');
    }
}
