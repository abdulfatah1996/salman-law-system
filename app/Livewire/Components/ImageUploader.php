<?php

namespace App\Livewire\Components;

use Livewire\Component;
use Livewire\WithFileUploads;

class ImageUploader extends Component
{
    use WithFileUploads;

    public $files = [];

    protected $rules = [
        'files.*' => 'max:5120|mimes:jpg,jpeg,png,pdf,doc,docx',
    ];

    public function updatedFiles()
    {
        $this->validateOnly('files.*');
    }

    public function removeFile($index)
    {
        unset($this->files[$index]);
        $this->files = array_values($this->files); // إعادة ترتيب المفاتيح
    }

    public function save()
    {
        $this->validate();

        foreach ($this->files as $file) {
            $file->store('uploads', 'public');
        }

        $this->reset('files');
        session()->flash('success', '✅ تم رفع الملفات بنجاح');
    }


    public function render()
    {
        return view('livewire.components.image-uploader');
    }
}
